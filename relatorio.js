// ========================================
// RELATORIO.JS - Scripts da página de relatórios
// ========================================

// Botão de menu mobile
const openMenu = document.getElementById('openMenu');
const closeMenu = document.getElementById('closeMenu');
const menu = document.getElementById('menu');

if (openMenu && closeMenu && menu) {
    openMenu.addEventListener('click', () => {
        menu.classList.add('active');
        menu.style.display = 'flex';
        setTimeout(() => {
            menu.style.opacity = '1';
        }, 10);
    });

    closeMenu.addEventListener('click', () => {
        menu.style.opacity = '0';
        setTimeout(() => {
            menu.style.display = 'none';
            menu.classList.remove('active');
        }, 300);
    });

    // Fechar menu ao clicar em um link
    const menuLinks = menu.querySelectorAll('a');
    menuLinks.forEach(link => {
        link.addEventListener('click', () => {
            menu.style.opacity = '0';
            setTimeout(() => {
                menu.style.display = 'none';
                menu.classList.remove('active');
            }, 300);
        });
    });
}

// Botão "Voltar ao Topo"
const btnTopo = document.getElementById('btnTopo');

if (btnTopo) {
    // Mostrar/ocultar botão baseado no scroll
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            btnTopo.style.display = 'flex';
        } else {
            btnTopo.style.display = 'none';
        }
    });

    // Ação de clique para voltar ao topo
    btnTopo.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Adicionar efeito de destaque ao passar o mouse nas linhas da tabela
const tableRows = document.querySelectorAll('tbody tr');

tableRows.forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.01)';
        this.style.transition = 'transform 0.2s';
    });

    row.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
});

// Função para expandir/recolher conteúdo longo
const conteudoCells = document.querySelectorAll('.conteudo');

conteudoCells.forEach(cell => {
    if (cell.scrollWidth > cell.clientWidth) {
        cell.style.cursor = 'pointer';
        cell.title = 'Clique para ver mais';

        cell.addEventListener('click', function() {
            if (this.style.whiteSpace === 'normal') {
                this.style.whiteSpace = 'nowrap';
                this.style.overflow = 'hidden';
            } else {
                this.style.whiteSpace = 'normal';
                this.style.overflow = 'visible';
            }
        });
    }
});

// Estatísticas rápidas
window.addEventListener('DOMContentLoaded', () => {
    // Calcular totais
    const sections = document.querySelectorAll('section');
    let totalRegistros = 0;

    sections.forEach(section => {
        const tableInfo = section.querySelector('.table-info strong');
        if (tableInfo) {
            const numero = parseInt(tableInfo.textContent);
            if (!isNaN(numero)) {
                totalRegistros += numero;
            }
        }
    });

    console.log('=== ESTATÍSTICAS DO SISTEMA ===');
    console.log('Total de registros:', totalRegistros);
});

// Função de busca nas tabelas (pode ser expandida)
function criarCampoBusca() {
    const sections = document.querySelectorAll('section');

    sections.forEach(section => {
        const table = section.querySelector('table');
        if (!table) return;

        // Criar campo de busca
        const searchDiv = document.createElement('div');
        searchDiv.className = 'search-container';
        searchDiv.innerHTML = `
            <input type="text" placeholder="Buscar nesta tabela..." class="search-input">
        `;

        const h1 = section.querySelector('h1');
        if (h1) {
            h1.after(searchDiv);
        }

        const searchInput = searchDiv.querySelector('.search-input');
        const tbody = table.querySelector('tbody');
        const rows = tbody.querySelectorAll('tr');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
}

// Descomentar para ativar busca nas tabelas
// criarCampoBusca();

// Proteção contra fechamento acidental da página
let dadosModificados = false;

window.addEventListener('beforeunload', (e) => {
    if (dadosModificados) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Animação suave de entrada das tabelas
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '0';
            entry.target.style.transform = 'translateY(20px)';
            entry.target.style.transition = 'all 0.6s ease';

            setTimeout(() => {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }, 100);

            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.1
});

// Observar todas as sections
document.querySelectorAll('section').forEach(section => {
    observer.observe(section);
});

console.log('✅ Relatório carregado com sucesso!');