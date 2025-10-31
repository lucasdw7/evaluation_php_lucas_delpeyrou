/* Création d'une table */
CREATE TABLE IF NOT EXISTS book(
    id_book INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    title VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    publication_date DATETIME NOT NULL,
    author VARCHAR(50) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS users(
    id_users INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS category(
    id_category INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE
) ENGINE = InnoDB;


/* Ajout des contraintes de clé étrangère */

ALTER TABLE book
ADD COLUMN id_category INT;
ALTER TABLE book
ADD CONSTRAINT fk_book_category FOREIGN KEY (id_category) REFERENCES category(id_category);

ALTER TABLE book
ADD COLUMN id_users INT;
ALTER TABLE book
ADD CONSTRAINT fk_book_users FOREIGN KEY (id_users) REFERENCES users(id_users);