document.getElementById("loginForm").addEventListener("submit", async function (event) {
  event.preventDefault();

  const email = document.getElementById("email").value.trim();
  const senha = document.getElementById("senha").value;
  const erro = document.getElementById("mensagemErro");

  erro.textContent = "";

  const dados = new FormData();
  dados.append("email", email);
  dados.append("senha", senha);

  let resposta, texto;
  try {
    resposta = await fetch("login.php", { method: "POST", body: dados });
    texto = await resposta.text();
  } catch (e) {
    erro.textContent = "Não foi possível conectar ao servidor. Verifique se o Apache está ligado no XAMPP e abra o site por http://localhost/.";
    return;
  }

  let resultado;
  try {
    resultado = JSON.parse(texto);
  } catch (e) {
    console.error("Resposta inesperada do servidor:", texto);
    erro.textContent = "O servidor não executou o PHP (código " + resposta.status + "). Abra o site pelo Apache do XAMPP, em http://localhost/PI-2026/login.html, com a pasta dentro de htdocs.";
    return;
  }

  if (!resultado.ok) {
    if (resultado.detalhe) console.error(resultado.detalhe);
    erro.textContent = resultado.mensagem;
    return;
  }

  localStorage.setItem("usuarioNome", resultado.nome);
  localStorage.setItem("usuarioIdade", resultado.idade);

  window.location.href = "principal.html";
});
