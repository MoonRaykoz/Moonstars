<?php
include('../includes/header.php')
?>


<div class="col-md-5">
    <div class="jumbotron">
        <h1 class="display-3">Moonstars</h1>
        <p class="lead">Es una página web donde puedes comprar tus juegos favoritos a mitad del precio prestablecido en Steam</p>
        <hr class="my-2">
        <p>More info</p>
        <p class="lead">
            <a class="btn btn-primary btn-lg" href="Jumbo action link" role="button">Contactanos!</a>
        </p>
    </div>
</div>

<div class="col-md-7">
    <form>
    <div class = "form-group">
    <label for="exampleInputEmail1">Correo Electrónico</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ingresa tu email">
    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
    </div>
    <div class="form-group">
    <label for="exampleInputPassword1">Mensaje</label>
    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Introduce un mensaje!">
    </div>
    <div class="form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Quiero recibir notificaciones de ofertas</label>
    </div>
    <button type="submit" class="btn btn-primary">Enviar!</button>
    </form>
    
    
</div>

<?php
include('../includes/footer.php')
?>