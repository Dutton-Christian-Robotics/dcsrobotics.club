require('dotenv').config();
const admin = require('firebase-admin');
const serviceAccount = require('./firebaseadmin.json');

admin.initializeApp({
	credential: admin.credential.cert(serviceAccount),
	databaseURL: process.env.FIREBASE_URL
});
const db = admin.database();
const auth = admin.auth();
module.exports = { db, auth };