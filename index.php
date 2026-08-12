<?php include('head.html'); ?>
<body>
    <?php include('navbar.html'); ?>
    <h1>Hello, world!</h1>
</body>
</html>
<style>
    #navlink-home{
        color: light-dark(var(--nav-hover-light),var(--nav-hover-dark));
    }
</style>
<script>
    document.getElementById("nav-title").href = "#";
    document.getElementById("navlink-home").href = "#";
</script>