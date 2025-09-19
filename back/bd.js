const { Pool } = require('pg');  // creation classe pool  avec module de postgre

const pool = new Pool({  // mise a jour  classe  pool 
  user: 'postgres',
  host: 'localhost',
  database: 'postgres',         
  password: 'admin',
  port: 5432,
});

pool.connect()  // connection a la BDD
  .then(() => console.log('Connecté à PostgreSQL')) // réussi
  .catch(err => console.error('Erreur de connexion', err));  // échoué


