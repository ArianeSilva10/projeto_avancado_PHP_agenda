<?php

include_once("templates/header.php");

?>

<div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Editar Contato</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
        <input type="hidden" name="type" value="edit">
        <input type="hidden" name="id" value="<?= $contact['id'] ?>">
        <div class="form-group">
            <label for="name">Nome do contato</label>
            <input class="form-control" type="text" id="name" name="name" required placeholder="Digite o nome do contato" value="<?= $contact['name'] ?>">
        </div>
        <div class="form-group">
            <label for="phone">Telefone do contato</label>
            <input class="form-control" type="text" id="phone" name="phone" required placeholder="Digite o telefone do contato" value="<?= $contact['phone'] ?>">
        </div>
        <div class="form-group">
            <label for="observations">Observações do contato:</label>
            <textarea class="form-control" id="observations" name="observations" placeholder="Digite as observações do contato" rows="3"><?= $contact['observations'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>

<?php

include_once("templates/footer.php");

?>