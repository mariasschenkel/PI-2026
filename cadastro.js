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

  try {
    const resposta = await fetch("salvar.php", { method: "POST", body: dados });
    const resultado = await resposta.json();
    
    if (!resultado.ok) {
      alert(resultado.mensagem);
      return;
    }

    localStorage.setItem("usuarioNome", resultado.nome);
    localStorage.setItem("usuarioIdade", resultado.idade);

    window.location.href = "principal.html";

  } catch (erro) {
    alert("Não foi possível conectar ao servidor. Verifique se o Apache e o MySQL estão ligados e se a página foi aberta por http://localhost/.");
  }
});