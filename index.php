<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna Boutique — Moda com alma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <header class="topbar">
        <div class="container">
            <div class="brand">
                <span class="brand-mark">L</span>
                <div>
                    <h1>Luna Boutique</h1>
                    <p>Moda autoral com toque contemporâneo</p>
                </div>
            </div>
            <nav>
                <a href="#catalogo">Coleções</a>
                <a href="#cadastro">Cadastro</a>
                <a href="#contato">Contato</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero__content">
                <div>
                    <span class="label">Nova coleção cápsula</span>
                    <h2>Elegância minimalista para histórias inesquecíveis</h2>
                    <p>Explore tecidos fluidos, paleta orgânica e peças pensadas para acompanhar cada movimento com leveza.</p>
                    <button type="button" class="cta" data-scroll="#cadastro">Cadastrar nova peça</button>
                </div>
                <div class="hero__card">
                    <img src="https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=900&q=80" alt="Coleção de roupas em arara">
                    <div class="hero__card-shadow"></div>
                </div>
            </div>
        </section>

        <section id="cadastro" class="dashboard">
            <div class="container dashboard__grid">
                <div class="panel panel--form">
                    <div class="panel__header">
                        <h3 id="formTitle">Cadastrar peça</h3>
                        <p>Gerencie o catálogo da loja em tempo real.</p>
                    </div>
                    <form id="productForm" novalidate>
                        <input type="hidden" name="id" id="productId">
                        <div class="field">
                            <label for="name">Nome da peça</label>
                            <input type="text" id="name" name="name" placeholder="Ex.: Vestido Aurora" required>
                        </div>
                        <div class="field field--inline">
                            <div>
                                <label for="price">Preço (R$)</label>
                                <input type="number" id="price" name="price" min="0" step="0.01" placeholder="249.90" required>
                            </div>
                            <div>
                                <label for="image_url">Imagem (URL)</label>
                                <input type="url" id="image_url" name="image_url" placeholder="https://..." required>
                            </div>
                        </div>
                        <div class="field">
                            <label for="description">Descrição</label>
                            <textarea id="description" name="description" rows="3" placeholder="Detalhes sobre tecido, modelagem e inspiração." required></textarea>
                        </div>
                        <div class="field">
                            <span class="field__label">Cores disponíveis</span>
                            <div class="options" id="colorOptions">
                                <label class="option">
                                    <input type="checkbox" name="colors[]" value="Branco">
                                    <span>Branco</span>
                                </label>
                                <label class="option">
                                    <input type="checkbox" name="colors[]" value="Preto">
                                    <span>Preto</span>
                                </label>
                                <label class="option">
                                    <input type="checkbox" name="colors[]" value="Areia">
                                    <span>Areia</span>
                                </label>
                                <label class="option">
                                    <input type="checkbox" name="colors[]" value="Terracota">
                                    <span>Terracota</span>
                                </label>
                                <label class="option">
                                    <input type="checkbox" name="colors[]" value="Verde Oliva">
                                    <span>Verde Oliva</span>
                                </label>
                                <label class="option">
                                    <input type="checkbox" name="colors[]" value="Azul Céu">
                                    <span>Azul Céu</span>
                                </label>
                            </div>
                        </div>
                        <div class="field">
                            <span class="field__label">Tamanhos</span>
                            <div class="options">
                                <label class="option"><input type="checkbox" name="sizes[]" value="PP"><span>PP</span></label>
                                <label class="option"><input type="checkbox" name="sizes[]" value="P"><span>P</span></label>
                                <label class="option"><input type="checkbox" name="sizes[]" value="M"><span>M</span></label>
                                <label class="option"><input type="checkbox" name="sizes[]" value="G"><span>G</span></label>
                                <label class="option"><input type="checkbox" name="sizes[]" value="GG"><span>GG</span></label>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="primary">Salvar peça</button>
                            <button type="button" class="ghost" id="cancelEdit">Cancelar</button>
                        </div>
                    </form>
                </div>

                <div class="panel panel--list">
                    <div class="panel__header">
                        <div>
                            <h3>Catálogo em destaque</h3>
                            <p>Visualize, edite e publique em segundos.</p>
                        </div>
                        <div class="search">
                            <input type="text" id="search" placeholder="Pesquisar por nome ou cor">
                            <span class="search__icon">⌕</span>
                        </div>
                    </div>
                    <div id="productGrid" class="product-grid"></div>
                </div>
            </div>
        </section>
    </main>

    <footer id="contato" class="footer">
        <div class="container footer__grid">
            <div>
                <h4>Luna Boutique</h4>
                <p>Rua das Flores, 128 — São Paulo, Brasil</p>
                <p>contato@lunaboutique.com.br · (11) 4118-0090</p>
            </div>
            <div>
                <h4>Horários</h4>
                <p>Seg a Sex — 10h às 19h</p>
                <p>Sábado — 11h às 17h</p>
            </div>
            <div>
                <h4>Redes</h4>
                <p>@lunaboutique no Instagram e Pinterest</p>
            </div>
        </div>
        <p class="footer__signature">Feito com carinho para encantar cada cliente.</p>
    </footer>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <template id="productCardTemplate">
        <article class="product-card">
            <div class="product-card__media">
                <img src="" alt="">
            </div>
            <div class="product-card__body">
                <div class="product-card__header">
                    <h4></h4>
                    <span class="price"></span>
                </div>
                <p class="description"></p>
                <div class="badge-group colors"></div>
                <div class="badge-group sizes"></div>
                <div class="card-actions">
                    <button type="button" class="ghost small edit">Editar</button>
                    <button type="button" class="danger small delete">Remover</button>
                </div>
            </div>
        </article>
    </template>

    <script src="assets/script.js" defer></script>
</body>
</html>

