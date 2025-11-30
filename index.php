<?php include('layouts/header.php'); ?>
  <div class="card w-100" style="max-width:640px;">
    <div class="card-body text-center">
      <h1 class="card-title mb-3">Descubra seu Signo</h1>
      <p class="mb-4">Insira sua data de nascimento e clique em Consultar.</p>
      <form id="signo-form" method="POST" action="show_zodiac_sign.php" class="d-flex flex-column align-items-center">
        <input class="form-control mb-3 w-75 mx-auto" type="date" name="data_nascimento" required>
        <button class="btn btn-primary" type="submit">Consultar</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
