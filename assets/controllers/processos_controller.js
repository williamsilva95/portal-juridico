import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'form',
        'resultados',
        'painel',
        'painelConteudo',
    ];

    static values = {
        searchUrl: String,
        detailUrl: String,
        favoritosUrl: String,
    };

    connect() {
        if (this.hasFavoritosUrlValue) {
            this.carregarFavoritos();
            return;
        }

        this.atualizarFavoritos();
    }

    async buscar(event) {
        if (event) {
            event.preventDefault();
        }

        if (this.abortController) {
            this.abortController.abort();
        }

        this.abortController = new AbortController();

        const parametros = new URLSearchParams(
            new FormData(this.formTarget)
        );

        this.resultadosTarget.innerHTML = `
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                    <p class="text-muted mb-0">Carregando processos...</p>
                </div>
            </div>
        `;

        try {
            const resposta = await fetch(
                `${this.searchUrlValue}?${parametros.toString()}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: this.abortController.signal,
                }
            );

            if (!resposta.ok) {
                throw new Error('Não foi possível carregar os processos.');
            }

            const dados = await resposta.json();

            this.resultadosTarget.innerHTML = dados.html;
            this.atualizarFavoritos();
        } catch (erro) {
            if (erro.name === 'AbortError') {
                return;
            }

            this.resultadosTarget.innerHTML = `
                <div class="alert alert-danger mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Ocorreu um erro ao carregar os processos.
                    Tente novamente.
                </div>
            `;
        }
    }

    async carregarFavoritos() {
        if (this.abortController) {
            this.abortController.abort();
        }

        this.abortController = new AbortController();

        const parametros = new URLSearchParams();

        this.obterFavoritos().forEach(id => {
            parametros.append('ids[]', id);
        });

        try {
            const resposta = await fetch(
                `${this.favoritosUrlValue}?${parametros.toString()}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: this.abortController.signal,
                }
            );

            if (!resposta.ok) {
                throw new Error('Não foi possível carregar os favoritos.');
            }

            const dados = await resposta.json();

            this.resultadosTarget.innerHTML = dados.html;
            this.atualizarFavoritos();
        } catch (erro) {
            if (erro.name === 'AbortError') {
                return;
            }

            this.resultadosTarget.innerHTML = `
                <div class="alert alert-danger mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Não foi possível carregar os favoritos.
                    Tente novamente.
                </div>
            `;
        }
    }

    limpar() {
        this.formTarget.querySelector('[name="numero"]').value = '';
        this.formTarget.querySelector('[name="parte"]').value = '';
        this.formTarget.querySelector('[name="situacao"]').value = '';
        this.formTarget.querySelector('[name="ordem"]').value = 'movimentacao';

        this.buscar();
    }

    alternarFavorito(event) {
        event.preventDefault();

        const botao = event.currentTarget;
        const id = botao.dataset.processosIdParam;

        if (!id) {
            return;
        }

        const favoritos = this.obterFavoritos();
        const removendo = favoritos.includes(id);

        if (removendo) {
            this.salvarFavoritos(
                favoritos.filter(favorito => favorito !== id)
            );

            if (this.hasFavoritosUrlValue) {
                const botoes = this.resultadosTarget.querySelectorAll(
                    '[data-favorito]'
                );

                botoes.forEach(item => {
                    if (item.dataset.processosIdParam === id) {
                        item.closest('.processo-card, tr')?.remove();
                    }
                });

                const cards = this.resultadosTarget.querySelectorAll(
                    '.processo-card'
                );

                const linhas = this.resultadosTarget.querySelectorAll(
                    'tbody tr'
                );

                if (cards.length === 0 && linhas.length === 0) {
                    this.carregarFavoritos();
                    return;
                }
            }
        } else {
            this.salvarFavoritos([...favoritos, id]);
        }

        this.atualizarFavoritos();
    }

    obterFavoritos() {
        try {
            const favoritos = JSON.parse(
                localStorage.getItem('processos-favoritos') || '[]'
            );

            return Array.isArray(favoritos)
                ? favoritos.map(String)
                : [];
        } catch {
            return [];
        }
    }

    salvarFavoritos(favoritos) {
        try {
            localStorage.setItem(
                'processos-favoritos',
                JSON.stringify(favoritos)
            );
        } catch {

        }
    }

    atualizarFavoritos() {
        const favoritos = this.obterFavoritos();

        this.element.querySelectorAll('[data-favorito]').forEach(botao => {
            const favorito = favoritos.includes(
                String(botao.dataset.processosIdParam)
            );

            const icone = botao.querySelector('i');

            botao.classList.toggle('ativo', favorito);
            botao.setAttribute('aria-pressed', String(favorito));
            botao.setAttribute(
                'aria-label',
                favorito
                    ? 'Remover dos favoritos'
                    : 'Adicionar aos favoritos'
            );
            botao.setAttribute(
                'title',
                favorito
                    ? 'Remover dos favoritos'
                    : 'Adicionar aos favoritos'
            );

            if (icone) {
                icone.className = favorito
                    ? 'bi bi-star-fill'
                    : 'bi bi-star';
            }
        });
    }

    async abrirDetalhes(event) {
        event.preventDefault();

        const id = event.params.id;

        if (!id) {
            return;
        }

        if (this.detalhesAbortController) {
            this.detalhesAbortController.abort();
        }

        this.detalhesAbortController = new AbortController();
        this.botaoDetalhesAtual = event.currentTarget;

        this.painelConteudoTarget.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
                <p class="text-muted mb-0">Carregando detalhes do processo...</p>
            </div>
        `;

        const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(
            this.painelTarget
        );

        this.painelTarget.addEventListener(
            'hidden.bs.offcanvas',
            () => {
                if (this.botaoDetalhesAtual?.isConnected) {
                    this.botaoDetalhesAtual.focus();
                }
            },
            { once: true }
        );

        offcanvas.show();

        const url = this.detailUrlValue.replace(
            '/0/painel',
            `/${id}/painel`
        );

        try {
            const resposta = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: this.detalhesAbortController.signal,
            });

            if (!resposta.ok) {
                throw new Error('Não foi possível carregar os detalhes.');
            }

            const dados = await resposta.json();

            this.painelConteudoTarget.innerHTML = dados.html;
            this.atualizarFavoritos();
        } catch (erro) {
            if (erro.name === 'AbortError') {
                return;
            }

            this.painelConteudoTarget.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    Não foi possível carregar os detalhes do processo.
                    Tente novamente.
                </div>
            `;
        }
    }

    disconnect() {
        if (this.abortController) {
            this.abortController.abort();
        }

        if (this.detalhesAbortController) {
            this.detalhesAbortController.abort();
        }
    }
}
