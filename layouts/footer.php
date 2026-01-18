<footer></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });
   
</script>
<?php
if(isset($_SESSION["msg"])){
    ?>

<script>
         Toast.fire({
            icon: `<?= $_SESSION["msg"]["icon"] ?? "success" ?>`,
            title: `<?= $_SESSION["msg"]["text"] ?? "Success" ?>`
        });
</script>
<?php
}
?>

</body>

</html>
<?php
session_unset();