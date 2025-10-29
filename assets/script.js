const API_URL = 'api.php';

const form = document.getElementById('productForm');
const productGrid = document.getElementById('productGrid');
const formTitle = document.getElementById('formTitle');
const cancelEditButton = document.getElementById('cancelEdit');
const toast = document.getElementById('toast');
const searchInput = document.getElementById('search');
const primaryButton = form.querySelector('button.primary');

let products = [];

document.addEventListener('DOMContentLoaded', () => {
    attachEventListeners();
    resetForm();
    loadProducts();
});

function attachEventListeners() {
    form.addEventListener('submit', handleSubmit);
    cancelEditButton.addEventListener('click', resetForm);
    productGrid.addEventListener('click', handleCardActions);
    searchInput.addEventListener('input', handleSearch);

    document.querySelectorAll('[data-scroll]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            const target = document.querySelector(trigger.dataset.scroll);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

async function loadProducts() {
    try {
        const response = await fetch(API_URL);
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Não foi possível carregar os produtos.');
        }

        products = data.products;
        renderProducts(products);
    } catch (error) {
        showToast(error.message, 'error');
    }
}

async function handleSubmit(event) {
    event.preventDefault();

    const formData = new FormData(form);
    const isEditing = Boolean(formData.get('id'));
    formData.append('action', isEditing ? 'update' : 'create');

    toggleFormLoading(true);

    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            body: formData,
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Não foi possível salvar o produto.');
        }

        await loadProducts();

        showToast(isEditing ? 'Peça atualizada com sucesso.' : 'Peça adicionada com sucesso.');
        resetForm();
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        toggleFormLoading(false);
    }
}

function handleCardActions(event) {
    const card = event.target.closest('.product-card');
    if (!card) return;

    const productId = Number(card.dataset.id);
    const product = products.find((item) => item.id === productId);
    if (!product) return;

    if (event.target.classList.contains('edit')) {
        populateForm(product);
    }

    if (event.target.classList.contains('delete')) {
        deleteProduct(productId);
    }
}

async function deleteProduct(id) {
    const confirmation = confirm('Deseja realmente remover esta peça?');
    if (!confirmation) return;

    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id.toString());

    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            body: formData,
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Não foi possível remover o produto.');
        }

        showToast('Peça removida.');
        await loadProducts();
        resetForm();
    } catch (error) {
        showToast(error.message, 'error');
    }
}

function renderProducts(list) {
    productGrid.innerHTML = '';

    if (!list.length) {
        productGrid.innerHTML = '<p class="empty-state">Nenhum item encontrado. Cadastre novas peças para a coleção.</p>';
        return;
    }

    const template = document.getElementById('productCardTemplate');

    list.forEach((product) => {
        const clone = template.content.cloneNode(true);
        const card = clone.querySelector('.product-card');

        card.dataset.id = product.id;

        const image = clone.querySelector('img');
        image.src = product.image_url;
        image.alt = product.name;

        clone.querySelector('h4').textContent = product.name;
        clone.querySelector('.price').textContent = formatCurrency(product.price);
        clone.querySelector('.description').textContent = product.description;

        const colorsContainer = clone.querySelector('.badge-group.colors');
        const sizesContainer = clone.querySelector('.badge-group.sizes');

        colorsContainer.innerHTML = product.colors
            .map((color) => `<span>${escapeHtml(color)}</span>`)
            .join('');

        sizesContainer.innerHTML = product.sizes
            .map((size) => `<span>${escapeHtml(size)}</span>`)
            .join('');

        productGrid.appendChild(clone);
    });
}

function populateForm(product) {
    formTitle.textContent = 'Editar peça';
    primaryButton.textContent = 'Atualizar peça';
    cancelEditButton.style.display = 'inline-flex';

    document.getElementById('productId').value = product.id;
    document.getElementById('name').value = product.name;
    document.getElementById('price').value = product.price;
    document.getElementById('image_url').value = product.image_url;
    document.getElementById('description').value = product.description;

    toggleCheckboxes('colors[]', product.colors);
    toggleCheckboxes('sizes[]', product.sizes);

    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function toggleCheckboxes(name, selectedValues) {
    const checkboxes = form.querySelectorAll(`input[name="${name}"]`);
    checkboxes.forEach((checkbox) => {
        checkbox.checked = selectedValues.includes(checkbox.value);
    });
}

function resetForm() {
    form.reset();
    formTitle.textContent = 'Cadastrar peça';
    primaryButton.textContent = 'Salvar peça';
    cancelEditButton.style.display = 'none';
    document.getElementById('productId').value = '';

    // Ensure all checkboxes are unchecked
    form.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
        checkbox.checked = false;
    });
}

function handleSearch(event) {
    const term = event.target.value.toLowerCase().trim();

    if (!term) {
        renderProducts(products);
        return;
    }

    const filtered = products.filter((product) => {
        const haystack = [
            product.name,
            product.description,
            ...(product.colors || []),
            ...(product.sizes || []),
        ]
            .join(' ')
            .toLowerCase();

        return haystack.includes(term);
    });

    renderProducts(filtered);
}

function toggleFormLoading(isLoading) {
    primaryButton.disabled = isLoading;
    primaryButton.textContent = isLoading ? 'Salvando...' : (document.getElementById('productId').value ? 'Atualizar peça' : 'Salvar peça');
}

function showToast(message, type = 'success') {
    toast.textContent = message;
    toast.classList.remove('show');

    if (type === 'error') {
        toast.style.background = 'linear-gradient(135deg, #ff8a5c 0%, #ff4d5a 100%)';
        toast.style.color = '#fff';
    } else {
        toast.style.background = 'var(--surface)';
        toast.style.color = 'var(--primary)';
    }

    requestAnimationFrame(() => {
        toast.classList.add('show');
    });

    clearTimeout(showToast.timeout);
    showToast.timeout = setTimeout(() => {
        toast.classList.remove('show');
    }, 3200);
}

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value;
    return div.innerHTML;
}

function formatCurrency(value) {
    return Number(value).toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    });
}
