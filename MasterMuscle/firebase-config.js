// firebase-config.js — shared Firebase initialisation for Master Muscle
// Replace the firebaseConfig object values with your own project credentials
// from https://console.firebase.google.com → Project Settings → Your apps

import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import { getAuth, GoogleAuthProvider } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

const firebaseConfig = {
    apiKey: "AIzaSyBNoAoWwWkvXXH5OHvnSruhF-H826SJ-Fc",
    authDomain: "master-muscle.firebaseapp.com",
    projectId: "master-muscle",
    storageBucket: "master-muscle.firebasestorage.app",
    messagingSenderId: "1011259507909",
    appId: "1:1011259507909:web:ab37500bc6a2157a2adcac",
    measurementId: "G-KLLFH0QFDW"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const db = getFirestore(app);
const googleProvider = new GoogleAuthProvider();

export { auth, db, googleProvider };
