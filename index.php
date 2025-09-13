<?php include 'includes/header.php'; ?>

<style>
  :root{
    --p-1:#B8E0D2; --p-2:#C3DDFD; --p-3:#FDE2E4; --p-4:#FFF1DB;
    --text:#2E3A46; --accent:#7CB8A4; --accent-2:#7AA5F7;
    --input-h: 48px;
  }
  body{min-height:100vh;background:
      radial-gradient(1200px 600px at 10% -10%, var(--p-2) 0%, transparent 60%),
      radial-gradient(1000px 500px at 110% 0%, var(--p-3) 0%, transparent 60%),
      linear-gradient(135deg, var(--p-1), var(--p-4));
    position:relative;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;color:var(--text);}
  body::before{content:"";position:absolute; inset:0;background-image:
      url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 24 24' fill='%23e9f7f1' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M7.5 9.5c1.1 0 2-1.12 2-2.5s-.9-2.5-2-2.5-2 1.12-2 2.5.9 2.5 2 2.5Zm9 0c1.1 0 2-1.12 2-2.5s-.9-2.5-2-2.5-2 1.12-2 2.5.9 2.5 2 2.5ZM12 9c1.24 0 2.25-1.34 2.25-3S13.24 3 12 3 9.75 4.34 9.75 6 10.76 9 12 9Zm4.85 2.44c-1.2-.86-3.28-1.44-4.85-1.44s-3.65.58-4.85 1.44C5.38 12.64 5 13.45 5 14.32 5 16.38 7.61 18 12 18s7-1.62 7-3.68c0-.87-.38-1.68-2.15-2.88Z'/%3E%3C/svg%3E");
    background-size:80px 80px;opacity:.45;pointer-events:none;}
  .login-center { min-height:100vh; }
  .login-wrap{ width:min(520px, 92%); position:relative; }
  .login-card{ background:rgba(255,255,255,.75); backdrop-filter: blur(10px);
    border:1px solid rgba(255,255,255,.6); border-radius:18px; box-shadow:0 20px 40px rgba(0,0,0,.08); overflow:hidden; animation:pop .6s ease-out;}
  @keyframes pop{from{transform:translateY(10px);opacity:0}to{transform:translateY(0);opacity:1}}
  .login-header{ background:linear-gradient(135deg, var(--p-2), var(--p-1)); padding:22px; }
  .login-title{ margin:0; font-weight:800; color:#27424b; display:flex; align-items:center; gap:10px; }
  .logo-badge{ width:40px;height:40px;border-radius:50%;display:grid;place-items:center;
    background:linear-gradient(135deg, var(--accent), var(--accent-2));color:white; box-shadow:0 6px 16px rgba(122,165,247,.35);}
  .input-wrap { position: relative; height: var(--input-h); }
  .input-wrap .form-control{ height: var(--input-h); line-height: var(--input-h); border-radius:12px;
    border:1px solid #e7eef6; padding-left:42px; padding-right:40px; background:#fff; transition:box-shadow .2s, border-color .2s;}
  .input-wrap .form-control:focus{ border-color:#cfe0ff; box-shadow:0 0 0 .25rem rgba(122,165,247,.25);}
  .input-wrap .input-icon,.input-wrap .toggle-password{ position:absolute; top: calc(var(--input-h) / 2); transform: translateY(-50%);
    font-size:1rem;color:#8aa3b5; }
  .input-wrap .input-icon{ left:14px; pointer-events:none; } .input-wrap .toggle-password{ right:12px; cursor:pointer; }
  .was-validated .form-control:invalid,.form-control.is-invalid{ background-image: none !important; border-color:#F6B7BC; box-shadow: 0 0 0 .18rem rgba(246,183,188,.35);}
  .was-validated .form-control:valid,.form-control.is-valid{ background-image: none !important; border-color:#B8E0D2; box-shadow: 0 0 0 .18rem rgba(184,224,210,.4);}
  .invalid-feedback { margin-top:.35rem; color:#C76874; font-weight:500; }
  .btn-primary{ border:none; border-radius:12px; padding:12px 16px; font-weight:600;
    background:linear-gradient(90deg, var(--accent), var(--accent-2)); box-shadow:0 10px 22px rgba(124,184,164,.25); transition:transform .08s ease, filter .2s ease;}
  .btn-primary:hover{ filter:saturate(1.1) brightness(1.02) } .btn-primary:active{ transform:translateY(1px) }
  .recovery-link{ display:inline-flex; align-items:center; gap:.5rem; background:#ffffffcc; border:1px solid #ecf2ff;
    padding:10px 14px; border-radius:999px; color:#3b5770; text-decoration:none; transition:box-shadow .2s, transform .08s; }
  .recovery-link:hover{ box-shadow:0 8px 18px rgba(59,87,112,.12); transform:translateY(-1px); text-decoration:none; color:#2e465a; }
  .brand-note{ display:flex; align-items:center; gap:.5rem; color:#53707f; font-size:.9rem; }
</style>

<div class="login-center d-flex align-items-center justify-content-center px-3">
  <div class="login-wrap">
    <div class="login-card">
      <div class="login-header d-flex align-items-center justify-content-between">
        <h3 class="login-title">
          <span class="logo-badge"><i class="fas fa-paw"></i></span>
          Iniciar Sesión
        </h3>
        <span class="brand-note"><i class="fas fa-stethoscope"></i> Clínica Veterinaria</span>
      </div>

      <div class="p-4 p-md-5">
        <?php if (isset($_GET['logout'])): ?>
          <div class="alert alert-info mb-3">Has cerrado sesión correctamente.</div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
          <div class="alert alert-danger mb-4" id="errorMessage">
            <?= htmlspecialchars($_GET['error']) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="auth/login.php" class="needs-validation" novalidate>
          <div class="mb-3">
            <div class="input-wrap">
              <i class="fas fa-user input-icon"></i>
              <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
            </div>
            <div class="invalid-feedback">Introduce tu usuario.</div>
          </div>

          <div class="mb-3">
            <div class="input-wrap">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" name="password" id="password" class="form-control" placeholder="Contraseña" required>
              <i class="fas fa-eye toggle-password" id="togglePassword" title="Mostrar/Ocultar"></i>
            </div>
            <div class="invalid-feedback">Introduce tu contraseña.</div>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-sign-in-alt me-2"></i> Entrar
            </button>
          </div>
        </form>

        <div class="d-flex justify-content-center mt-4">
          <!-- RUTA RELATIVA -->
          <a class="recovery-link" href="auth/solicitar_reset.php">
            <i class="fas fa-envelope-open-text"></i> ¿Olvidaste tu contraseña?
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const togglePassword = document.querySelector("#togglePassword");
  const passwordInput = document.querySelector("#password");
  if (togglePassword && passwordInput) {
    togglePassword.addEventListener("click", () => {
      const type = passwordInput.type === "password" ? "text" : "password";
      passwordInput.type = type;
      togglePassword.classList.toggle("fa-eye-slash");
    });
  }
  const errorMessage = document.querySelector("#errorMessage");
  if (errorMessage){ setTimeout(()=>{ errorMessage.style.transition = "opacity .5s"; errorMessage.style.opacity = "0"; }, 3500); }
  (function(){
    const form = document.querySelector("form.needs-validation");
    if(!form) return;
    form.addEventListener("submit", function(e){
      if(!form.checkValidity()){ e.preventDefault(); e.stopPropagation(); }
      form.classList.add("was-validated");
    }, false);
  })();
</script>

<?php include 'includes/footer.php'; ?>
