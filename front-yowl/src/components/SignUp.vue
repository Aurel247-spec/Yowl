<template>
    <div class="container">
    <div class="signup-card">
        <div class="logo">
          <img src="../assets/logo.png" alt="Logo Bluedit" class="logo-image" />
        </div>
        <form class="signup-form">
          <label for="username"> Nom d'utilisateur </label>
          <input type="text" id="username" placeholder="Votre nom d'utilisateur" />
          <label for="email"> E-Mail </label>
          <input type="email" id="email" placeholder="Votre e-mail" />
          <label for="password"> Mot de passe </label>
          <input type="password" id="password" placeholder="Votre mot de passe" />
          <button type="button" class="button créer"> Créer un compte </button>
        </form>
    </div>
    </div>
  </template>
  
  <script>
  export default {
    name: 'SignUp',
    props: {
      msg: String
    }
  }
  </script>
  
  <style scoped>
  .container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-color: #F6F7F8;
    margin: 0;
  }
  
  .signup-card {
    background: #fff;
    padding: 4rem 2rem;
    border-radius: 10px;
    box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
    text-align: center;
    width: 100%;
    max-width: 400px;
    min-height: 600px;
  }
  


  .logo {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
  }
  
  .logo-image {
    max-width: 150px;
    height: auto;
  }
  
  .signup-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }
  

  label {
    text-align: left;
    font-size: 0.9rem;
    color: black;
  }
  
  input {
    padding: 0.8rem;
    border: 1px solid #CCCCCC;
    border-radius: 5px;
    font-size: 1rem;
  }

  input::placeholder {
  color: #cecdcd;
}

  
  .button {
    padding: 0.8rem;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
  }
  
  .button.créer {
    background-color: #03045E;
    color: #FFFFFF;
  }
  

  .button.créer:hover {
    background-color: #023E8A;
  }
  </style>
