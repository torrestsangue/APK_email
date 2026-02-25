 Base de données MySQL 
 
CREATE DATABASE apk_email;
USE apk_email;

 Table users (expéditeur / admin)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100),
  email VARCHAR(150) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
 Table emails (message principal)
CREATE TABLE emails (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  sujet VARCHAR(255) NOT NULL,
  contenu TEXT NOT NULL,
  statut ENUM('brouillon','en_attente','envoye','echec') DEFAULT 'brouillon',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

 Table destinataires (TO, CC, BCC)
CREATE TABLE destinataires (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email_id INT NOT NULL,
  adresse VARCHAR(150) NOT NULL,
  type ENUM('to','cc','bcc') DEFAULT 'to',

  FOREIGN KEY (email_id) REFERENCES emails(id) ON DELETE CASCADE
);

4) Table email_logs (historique d’envoi des mails )
CREATE TABLE email_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email_id INT NOT NULL,
  adresse VARCHAR(150) NOT NULL,
  statut ENUM('envoye','echec') NOT NULL,
  erreur TEXT NULL,
  date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,

  FOREIGN KEY (email_id) REFERENCES emails(id) ON DELETE CASCADE
);