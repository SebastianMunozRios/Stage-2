import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-firestore.js";

export * from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";
export * from "https://www.gstatic.com/firebasejs/10.12.0/firebase-firestore.js";

const firebaseConfig = {
  apiKey: "AIzaSyDjl5W5O4fQtBexyZVUO3L75xGTbUWmgcI",
  authDomain: "atsajain-exotique.firebaseapp.com",
  projectId: "atsajain-exotique",
  storageBucket: "atsajain-exotique.firebasestorage.app",
  messagingSenderId: "1056437315358",
  appId: "1:1056437315358:web:af25e112e80c61d7da0b0f",
  measurementId: "G-QC9TP5GJHY"
};

const app = initializeApp(firebaseConfig);

export const auth = getAuth(app);
export const db = getFirestore(app);
