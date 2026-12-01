// Gera o hash da senha (para não guardar a senha em texto puro)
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

document.getElementById("cadastroForm").addEventListener("submit", async function (event) {

  event.preventDefault();

  const nome = document.getElementById("nome").value.trim();
  const idade = document.getElementById("idade").value.trim();
  const email = document.getElementById("email").value.trim().toLowerCase();
  const senha = document.getElementById("senha").value;

  const necessidades = [...document.querySelectorAll("input[name='necessidades']:checked")].map(n => n.value);

  const nomeResp = document.getElementById("nomeResp").value.trim();
  const telResp = document.getElementById("telResp").value.trim();
  const emailResp = document.getElementById("emailResp").value.trim();

<<<<<<< HEAD
  // lê a lista de usuários já cadastrados
  let usuarios = [];
  try {
    usuarios = JSON.parse(localStorage.getItem("usuarios") || "[]");
  } catch (e) {
    usuarios = [];
  }

  // impede e-mail repetido
  if (usuarios.some(u => u.email === email)) {
    alert("Este e-mail já está cadastrado. Faça login.");
    return;
  }

  // salva o novo usuário com a senha criptografada
  usuarios.push({
    nome,
    idade,
    email,
    senhaHash: await gerarHash(senha),
    necessidades,
    responsavel: { nome: nomeResp, telefone: telResp, email: emailResp }
  });
  localStorage.setItem("usuarios", JSON.stringify(usuarios));

  // dados que a principal.html já usa
  localStorage.setItem("usuarioNome", nome);
  localStorage.setItem("usuarioIdade", idade);

  // redireciona para principal.html
=======
  localStorage.setItem("usuarioNome", nome);
  localStorage.setItem("usuarioIdade", idade);


>>>>>>> 09080b03c35137cc867e11ae63ac056c74023aff
  window.location.href = "principal.html";
});
