<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pago</title>

<link rel="stylesheet" href="pago.css">

<!-- PayPal -->
<script src="https://www.paypal.com/sdk/js?client-id=AfHdCM0bLlZ6PA_NdBVWRPX7xJ4wGlG4cPW1fF0qz-VWg7BaPq-C1Qdd4ug3j8HRdivL-9dcX3Iyloek"></script>
</head>

<body>

<!-- MENU ARRIBA -->
<header>
    <h1>Delicias Gourmet</h1>
    <nav>
        <a href="index.html"><h3>Inicio</h3></a>
    </nav>
</header>

<!-- CONTENIDO -->
<div class="contenedor">

    <h2>Registrar pago</h2>

    <div class="metodos-pago">

        <!-- IZQUIERDA -->
        <div class="lado">

            <div class="metodo">
                <h3>Pagar por transferencia</h3>
                <p>Banco: BBVA</p>
                <p>Cuenta: 1234567890</p>
                <p>CLABE: 012345678901234567</p>
                <p>Beneficiario: Delicias Gourmet SA.CV</p>
            </div>
        </div>

        <!-- DERECHA -->
        <div class="lado">

            <div class="metodo">
                <h3>Pago Presencial</h3>
                <p>Paga en efectivo cuando se llegue al establecimiento</p>
                <br>
                <p>Favor de llegar 10 minutos antes de la reservacion</p>
            </div>

        </div>

    </div>

    <p class="texto">o paga con</p>

    <!-- PAYPAL -->
    <div id="paypal-button-container"></div>

</div>

<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                
                amount: { value: 100 }
            }]
        });
    },

    onApprove: function(data, actions) {
        return actions.order.capture().then(function(detalles) {
            window.location.href = "pago.html";
        });
    },

    onCancel: function(data) {
        alert("Error en el pago");
    }
}).render('#paypal-button-container');
</script>

</body>
</html>
