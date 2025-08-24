<?php

include_once("templates/header.php");

?>

<div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Criando Contato</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
        <input type="hidden" name="type" value="create">
        <div class="form-group">
            <label for="name">Nome do contato</label>
            <input class="form-control" type="text" id="name" name="name" required placeholder="Digite o nome do contato">
        </div>
        <div class="form-group">
            <label for="phone">Telefone do contato</label>
            <input class="form-control" type="text" id="phone" name="phone" required placeholder="Digite o telefone do contato">
        </div>
        <div class="form-group">
            <label for="observations">Observações do contato:</label>
            <textarea class="form-control" id="observations" name="observations" placeholder="Digite as observações do contato" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>

<?php

include_once("templates/footer.php");

?>