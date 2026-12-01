document.getElementById("cadastroForm").addEventListener("submit", async function (event) {

  event.preventDefault();

  const nome = document.getElementById("nome").value.trim();
  const idade = document.getElementById("idade").value.trim();
  const email = document.getElementById("email").value.trim();
  const senha = document.getElementById("senha").value;

  const necessidades = [...document.querySelectorAll("input[name='necessidades']:checked")].map(n => n.value);

  const nomeResp = document.getElementById("nomeResp").value.trim();
  const telResp = document.getElementById("telResp").value.trim();
  const emailResp = document.getElementById("emailResp").value.trim();

  const dados = new FormData();
  dados.append("nome", nome);
  dados.append("idade", idade);
  dados.append("email", email);
  dados.append("senha", senha);
  necessidades.forEach(n => dados.append("necessidades[]", n));
  dados.append("nomeResp", nomeResp);
  dados.append("telResp", telResp);
  dados.append("emailResp", emailResp);

  let resposta, texto;
  try {
    resposta = await fetch("salvar.php", { method: "POST", body: dados });
    texto = await resposta.text();
  } catch (erro) {
    alert("Não foi possível conectar ao servidor. Verifique se o Apache está ligado no XAMPP e abra o site por http://localhost/ (não abra o arquivo direto).");
    return;
  }

  let resultado;
  try {
    resultado = JSON.parse(texto);
  } catch (erro) {
    console.error("Resposta inesperada do servidor:", texto);
    alert("O servidor não executou o PHP (código " + resposta.status + "). O site precisa ser aberto pelo Apache do XAMPP, em http://localhost/PI-2026/index.html, com a pasta do projeto dentro de htdocs. Não use o Live Server nem outra porta.");
    return;
  }

  if (!resultado.ok) {
    if (resultado.detalhe) console.error(resultado.detalhe);
    alert(resultado.mensagem);
    return;
  }

  localStorage.setItem("usuarioNome", resultado.nome);
  localStorage.setItem("usuarioIdade", resultado.idade);

  window.location.href = "principal.html";
});
