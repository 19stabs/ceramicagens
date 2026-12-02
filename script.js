const formulario = document.querySelector('#formulario');
const campos = formulario.elements;
const lista = document.querySelector('#lista');
const estadoLista = document.querySelector('#estado-lista');
const mensagem = document.querySelector('#mensagem');
const titulo = document.querySelector('#titulo-formulario');
const botaoSalvar = document.querySelector('#salvar');
const botaoCancelar = document.querySelector('#cancelar');
const moeda = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

function mostrarMensagem(texto, erro = false) {
    mensagem.textContent = texto;
    mensagem.classList.toggle('erro', erro);
}

function voltarAoCadastro() {
    formulario.reset();
    campos.id.value = '';
    titulo.textContent = 'Cadastrar produto';
    botaoSalvar.textContent = 'Cadastrar';
    botaoCancelar.hidden = true;
}

function preencherEdicao(produto) {
    campos.id.value = produto.id;
    campos.nome.value = produto.nome;
    campos.categoria.value = produto.categoria;
    campos.preco.value = produto.preco;
    campos.estoque.value = produto.estoque;
    titulo.textContent = 'Editar produto';
    botaoSalvar.textContent = 'Salvar alterações';
    botaoCancelar.hidden = false;
    mostrarMensagem('');
    campos.nome.focus();
}

function adicionarLinha(produto) {
    const linha = lista.insertRow();
    const valores = [produto.nome, produto.categoria, moeda.format(produto.preco), produto.estoque];

    for (const valor of valores) {
        linha.insertCell().textContent = valor;
    }

    const acoes = linha.insertCell();
    const editar = document.createElement('button');
    editar.textContent = 'Editar';
    editar.onclick = () => preencherEdicao(produto);

    const excluir = document.createElement('button');
    excluir.textContent = 'Excluir';
    excluir.onclick = () => excluirProduto(produto, excluir);
    acoes.append(editar, excluir);
}

async function listarProdutos() {
    try {
        const resposta = await fetch('produtos.php');
        const dados = await resposta.json();

        if (!resposta.ok) throw new Error(dados.mensagem);

        lista.replaceChildren();
        for (const produto of dados) adicionarLinha(produto);
        estadoLista.textContent = dados.length === 0 ? 'Nenhum produto cadastrado.' : '';
    } catch {
        estadoLista.textContent = 'Não foi possível carregar a lista. Verifique o PHP e o MySQL.';
    }
}

async function enviarProduto(dados) {
    const resposta = await fetch('produtos.php', { method: 'POST', body: dados });
    const resultado = await resposta.json();

    if (!resposta.ok) throw new Error(resultado.mensagem);
    return resultado.mensagem;
}

async function excluirProduto(produto, botao) {
    if (!confirm('Excluir "' + produto.nome + '"?')) return;

    const dados = new FormData();
    dados.set('acao', 'excluir');
    dados.set('id', produto.id);
    botao.disabled = true;
    try {
        mostrarMensagem(await enviarProduto(dados));
        if (campos.id.value === String(produto.id)) voltarAoCadastro();
        await listarProdutos();
    } catch (erro) {
        mostrarMensagem('Falha na exclusão. ' + erro.message, true);
    } finally {
        botao.disabled = false;
    }
}

formulario.addEventListener('submit', async (evento) => {
    evento.preventDefault();
    const dados = new FormData(formulario);
    dados.set('acao', campos.id.value ? 'editar' : 'cadastrar');
    botaoSalvar.disabled = true;

    try {
        mostrarMensagem(await enviarProduto(dados));
        voltarAoCadastro();
        await listarProdutos();
    } catch (erro) {
        mostrarMensagem('Falha ao salvar. ' + erro.message, true);
    } finally {
        botaoSalvar.disabled = false;
    }
});

botaoCancelar.onclick = voltarAoCadastro;
listarProdutos();
