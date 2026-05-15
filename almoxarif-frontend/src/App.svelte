<script>
  let username = '';
  let password = '';
  let token = localStorage.getItem('suap_token') || null;
  let userData = null;
  let errorMsg = '';

  const backendUrl = 'http://localhost:8000/api';

  // Executa automaticamente se já existir token salvo
  if (token) {
    fetchUserData();
  }

  async function handleLogin() {
      errorMsg = '';
      try {
        const response = await fetch(`${backendUrl}/login`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password })
        });

        const contentType = response.headers.get("content-type");
        if (!contentType || !contentType.includes("application/json")) {
          throw new Error(`Erro no Servidor: Retorno inesperado (Status ${response.status})`);
        }

        const data = await response.json();

        if (!response.ok) {
           // Lança o erro detalhado vindo do backend
           throw new Error(data.details?.detail || data.error || 'Falha na autenticação');
        }

        token = data.access;
        localStorage.setItem('suap_token', token);

        await fetchUserData();
      } catch (error) {
        console.error("LOG DE ERRO:", error); // Verifique isso no Console (F12)
        errorMsg = error.message; // Exibe o erro real na tela
      }
    }

  async function fetchUserData() {
    try {
      const response = await fetch(`${backendUrl}/me`, {
        method: 'GET',
        headers: { 'Authorization': `Bearer ${token}` }
      });

      if (!response.ok) throw new Error('Token inválido ou expirado');

      userData = await response.json();
    } catch (error) {
      handleLogout(); // Limpa estado se falhar
    }
  }

  function handleLogout() {
    token = null;
    userData = null;
    localStorage.removeItem('suap_token');
  }
</script>

<main>
  {#if !token || !userData}
    <!-- TELA DE LOGIN -->
    <div class="login-box">
      <h2>AlmoxarIF - Login</h2>
      {#if errorMsg} <p style="color: red;">{errorMsg}</p> {/if}

      <div>
        <label>Matrícula (SUAP):</label>
        <input type="text" bind:value={username} placeholder="Ex: 1234567" />
      </div>
      <div>
        <label>Senha:</label>
        <input type="password" bind:value={password} />
      </div>
      <button on:click={handleLogin}>Entrar</button>
    </div>
  {:else}
    <!-- TELA DO USUÁRIO LOGADO -->
    <div class="dashboard">
      <h2>Bem-vindo ao AlmoxarIF</h2>
      <div class="user-info">
        <p><strong>Nome:</strong> {userData.nome_usual}</p>
        <p><strong>Matrícula:</strong> {userData.matricula}</p>
        <p><strong>Setor:</strong> {userData.setor_suap || 'Não informado na API'}</p>
        <p><strong>Campus:</strong> {userData.campus}</p>
      </div>
      <button on:click={handleLogout}>Sair</button>
    </div>
  {/if}
</main>

<style>
  main { font-family: Arial, sans-serif; padding: 2rem; max-width: 400px; margin: auto; }
  .login-box, .dashboard { border: 1px solid #ccc; padding: 1.5rem; border-radius: 8px; }
  input { display: block; width: 100%; margin-bottom: 1rem; padding: 0.5rem; }
  button { width: 100%; padding: 0.7rem; background-color: #2e7d32; color: white; border: none; cursor: pointer; }
  button:hover { background-color: #1b5e20; }
  .user-info p { margin: 0.5rem 0; }
</style>