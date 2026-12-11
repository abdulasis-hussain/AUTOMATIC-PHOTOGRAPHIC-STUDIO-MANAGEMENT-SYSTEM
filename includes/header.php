<!-- header.php -->
<header>
    <a href="index.php">
        <img src="images/logo black 2.png" alt="Galol Pixels Logo">
    </a>
    <nav>
        <a href="about.php">About</a>
        <a href="signup.php">Signup</a>
        <a href="Login.php?role=admin">Admin Login</a>
    </nav>
</header>

<!-- Inline CSS for header styling -->
<style>
/* Header Styles */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #4A4E69;
    padding: 20px 40px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

header a {
    text-decoration: none;
    color: #fff;
    font-size: 18px;
    font-weight: 600;
    margin-left: 20px;
    transition: color 0.3s ease;
}

header a:hover {
    color: #C9ADA7;
}

header img {
    height: 50px;
    width: auto;
    transition: transform 0.3s ease;
}

header img:hover {
    transform: scale(1.1);
}

/* Navbar */
nav {
    display: flex;
    align-items: center;
}

/* Mobile responsive styles */
@media screen and (max-width: 768px) {
    header {
        flex-direction: column;
        align-items: flex-start;
    }

    nav {
        margin-top: 10px;
        width: 100%;
        display: flex;
        justify-content: space-between;
    }

    header a {
        margin-left: 10px;
        font-size: 16px;
    }
}
</style>
