document.getElementById("loginForm").addEventListener("submit", async function (event) {
  event.preventDefault();

  const email = document.getElementById("email").value.trim();
  const senha = document.getElementById("senha").value;
  const erro = document.getElementById("mensagemErro");

  erro.textContent = "";

  const dados = new FormData();
  dados.append("email", email);
  dados.append("senha", senha);

  try {
    const resposta = await fetch("login.php", { method: "POST", body: dados });
    const resultado = await resposta.json();

    if (!resultado.ok) {
      erro.textContent = resultado.mensagem;
      return;
    }

    localStorage.setItem("usuarioNome", resultado.nome);
    localStorage.setItem("usuarioIdade", resultado.idade);

    window.location.href = "principal.html";

  } catch (e) {
    erro.textContent = "Não foi possível conectar ao servidor. Verifique se o Apache e o MySQL estão ligados.";
  }
});