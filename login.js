// ========================================
// LOGIN.JS - APENAS ANIMAÇÕES DE INTERFACE
// Toda lógica de autenticação está no PHP
// ========================================

// Elementos da interface
var btnSignin = document.querySelector("#signin");
var btnSignup = document.querySelector("#signup");
var body = document.querySelector("body");

// Alternar entre telas de login e cadastro
btnSignin.addEventListener("click", function() {
    body.className = "sign-in-js";
});

btnSignup.addEventListener("click", function() {
    body.className = "sign-up-js";
});

// Toggle para mostrar/ocultar senha no login
let btnToggleSenha = document.querySelector('#toggleSenha');

if (btnToggleSenha) {
    btnToggleSenha.addEventListener('click', () => {
        let inputSenha = document.querySelector('#senha');
        
        if (inputSenha.getAttribute('type') === 'password') {
            inputSenha.setAttribute('type', 'text');
            btnToggleSenha.classList.remove('fa-eye');
            btnToggleSenha.classList.add('fa-eye-slash');
        } else {
            inputSenha.setAttribute('type', 'password');
            btnToggleSenha.classList.remove('fa-eye-slash');
            btnToggleSenha.classList.add('fa-eye');
        }
    });
}

// Permitir login com Enter
let campoSenha = document.querySelector('#senha');
if (campoSenha) {
    campoSenha.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.target.form.submit();
        }
    });
}

// Permitir cadastro com Enter
let campoSenhaCadastro = document.querySelector('#senhaCadastro');
if (campoSenhaCadastro) {
    campoSenhaCadastro.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.target.form.submit();
        }
    });
}

// Se houver mensagem de sucesso no cadastro, mudar para tela de login após 2 segundos
window.addEventListener('DOMContentLoaded', function() {
    let sucessoMsg = document.querySelector('.alert-success');
    if (sucessoMsg) {
        setTimeout(() => {
            body.className = "sign-in-js";
        }, 2000);
    }
});