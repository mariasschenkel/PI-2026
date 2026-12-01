// Gera o hash da senha (mesma função usada no cadastro.js)
async function gerarHash(texto) {
  if (window.crypto && crypto.subtle) {
    const dados = new TextEncoder().encode(texto);
    const buffer = await crypto.subtle.digest("SHA-256", dados);
    return [...new Uint8Array(buffer)]
      .map(b => b.toString(16).padStart(2, "0"))
      .join("");
  }
  // alternativa para navegadores sem suporte
  return btoa(unescape(encodeURIComponent(texto)));
}

document.getElementById("loginForm").addEventListener("submit", async function (event) {
  event.preventDefault();

  const email = document.getElementById("email").value.trim().toLowerCase();
  const senha = document.getElementById("senha").value;
  const erro = document.getElementById("mensagemErro");

  erro.textContent = "";

  let usuarios = [];
  try {
    usuarios = JSON.parse(localStorage.getItem("usuarios") || "[]");
  } catch (e) {
    usuarios = [];
  }

  const senhaHash = await gerarHash(senha);
  const usuario = usuarios.find(u => u.email === email && u.senhaHash === senhaHash);

  if (!usuario) {
    erro.textContent = "E-mail ou senha incorretos.";
    return;
  }

  // grava os dados que a principal.html já usa
  localStorage.setItem("usuarioNome", usuario.nome);
  localStorage.setItem("usuarioIdade", usuario.idade);

  window.location.href = "principal.html";
});