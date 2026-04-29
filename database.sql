CREATE DATABASE sport;

USE sport;

CREATE TABLE utenti (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);

CREATE TABLE campi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50),
  tipo VARCHAR(50)
);

CREATE TABLE prenotazioni (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_utente INT,
  id_campo INT,
  data DATE
);
