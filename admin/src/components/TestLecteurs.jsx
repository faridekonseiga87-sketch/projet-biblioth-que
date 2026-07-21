import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API = axios.create({
    baseURL: 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

export default function TestLecteurs() {
    const [lecteurs, setLecteurs] = useState([]);
    
    const [cnib, setCnib] = useState('');
    const [nom, setNom] = useState('');
    const [prenom, setPrenom] = useState('');
    const [email, setEmail] = useState(''); // Nouvel état email
    const [structure, setStructure] = useState('');
    const [fonction, setFonction] = useState('');
    const [matricule, setMatricule] = useState('');
    const [telephone, setTelephone] = useState('');
    const [status, setStatus] = useState('actif');
    
    const [editingId, setEditingId] = useState(null);

    useEffect(() => {
        fetchLecteurs();
    }, []);

    const fetchLecteurs = () => {
        API.get('/lecteurs')
            .then(response => {
                const result = response.data;
                const lecteursList = Array.isArray(result) 
                    ? result 
                    : (result.data || result.lecteurs || []);
                setLecteurs(lecteursList);
            })
            .catch(error => console.error("Erreur récupération lecteurs :", error));
    };

    const handleEditClick = (lec) => {
        setEditingId(lec.id);
        setCnib(lec.cnib || '');
        setNom(lec.nom || '');
        setPrenom(lec.prenom || '');
        setEmail(lec.email || ''); // Charger l'email
        setStructure(lec.structure || '');
        setFonction(lec.fonction || '');
        setMatricule(lec.matricule || '');
        setTelephone(lec.telephone || '');
        setStatus(lec.status || 'actif');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const resetForm = () => {
        setEditingId(null);
        setCnib('');
        setNom('');
        setPrenom('');
        setEmail('');
        setStructure('');
        setFonction('');
        setMatricule('');
        setTelephone('');
        setStatus('actif');
    };

    const handleSubmit = async (e) => {
        e.preventDefault();

        const cnibRegex = /^[A-Z][0-9]{8}$/;
        if (!cnibRegex.test(cnib)) {
            alert("Format CNIB invalide ! (Ex: B12345678)");
            return;
        }

        const cleanTel = telephone.replace(/\s+/g, '');
        const telRegex = /^(\+226)?[0-9]{8}$/;
        if (!telRegex.test(cleanTel)) {
            alert("Format de téléphone invalide ! (8 chiffres requis)");
            return;
        }

        const payload = {
            cnib,
            nom,
            prenom,
            email,
            structure,
            fonction,
            matricule,
            telephone: cleanTel,
            status,
        };

        try {
            if (editingId) {
                const response = await API.put(`/lecteurs/${editingId}`, payload);
                const updated = response.data.data || response.data;
                setLecteurs(lecteurs.map(lec => lec.id === editingId ? (updated.id ? updated : { ...lec, ...payload }) : lec));
                alert("Lecteur mis à jour avec succès !");
            } else {
                const response = await API.post('/lecteurs', payload);
                const newLecteur = response.data.data || response.data;
                setLecteurs([...lecteurs, newLecteur]);
                alert("Lecteur enregistré avec succès !");
            }
            resetForm();
        } catch (error) {
            console.error("Erreur enregistrement :", error.response?.data);
            const errorMessages = error.response?.data?.errors 
                ? Object.values(error.response.data.errors).flat().join('\n') 
                : (error.response?.data?.message || error.message);
            alert("Erreur :\n" + errorMessages);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm("Voulez-vous vraiment supprimer ce lecteur ?")) return;
        try {
            await API.delete(`/lecteurs/${id}`);
            setLecteurs(lecteurs.filter(lec => lec.id !== id));
            if (editingId === id) resetForm();
            alert("Supprimé avec succès !");
        } catch (error) {
            alert(error.response?.data?.message || "Erreur lors de la suppression.");
        }
    };

    return (
        <div style={{ maxWidth: '850px', margin: '40px auto', fontFamily: 'Arial, sans-serif', padding: '20px', border: '1px solid #ccc', borderRadius: '8px', background: '#fff' }}>
            <h2>{editingId ? "Modifier le Lecteur" : "Gestion des Lecteurs"}</h2>

            <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '12px', marginBottom: '25px', background: '#f9f9f9', padding: '15px', borderRadius: '6px' }}>
                <div style={{ display: 'flex', gap: '10px' }}>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666' }}>CNIB :</label>
                        <input type="text" placeholder="B12345678" value={cnib} onChange={(e) => setCnib(e.target.value.toUpperCase())} maxLength={9} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666' }}>Matricule :</label>
                        <input type="text" placeholder="Matricule" value={matricule} onChange={(e) => setMatricule(e.target.value)} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                </div>

                <div style={{ display: 'flex', gap: '10px' }}>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666' }}>Nom :</label>
                        <input type="text" placeholder="OUEDRAOGO" value={nom} onChange={(e) => setNom(e.target.value.toUpperCase())} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666' }}>Prénom :</label>
                        <input type="text" placeholder="Jean" value={prenom} onChange={(e) => setPrenom(e.target.value.replace(/\b\w/g, l => l.toUpperCase()))} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                </div>

                {/* Champ Email de connexion */}
                <div>
                    <label style={{ fontSize: '12px', color: '#666' }}>Email (pour la connexion) :</label>
                    <input type="email" placeholder="jean.ouedraogo@example.com" value={email} onChange={(e) => setEmail(e.target.value)} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                </div>

                <div style={{ display: 'flex', gap: '10px' }}>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666' }}>Structure / Ministère :</label>
                        <input type="text" placeholder="Ministère de la Justice" value={structure} onChange={(e) => setStructure(e.target.value)} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666' }}>Fonction / Poste :</label>
                        <input type="text" placeholder="Agent" value={fonction} onChange={(e) => setFonction(e.target.value)} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                </div>

                <div style={{ display: 'flex', gap: '10px' }}>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666' }}>Téléphone :</label>
                        <input type="text" placeholder="70000000" value={telephone} onChange={(e) => setTelephone(e.target.value)} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666', display: 'block', marginBottom: '5px' }}>Statut :</label>
                        <select value={status} onChange={(e) => setStatus(e.target.value)} style={{ padding: '8px', width: '100%', boxSizing: 'border-box' }}>
                            <option value="actif">Actif</option>
                            <option value="suspendu">Suspendu</option>
                        </select>
                    </div>
                </div>

                <div style={{ display: 'flex', gap: '10px', marginTop: '10px' }}>
                    <button type="submit" style={{ flex: 1, padding: '10px', backgroundColor: editingId ? '#ffc107' : '#28a745', color: editingId ? '#000' : '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer', fontWeight: 'bold' }}>
                        {editingId ? "Mettre à jour" : "Ajouter le lecteur"}
                    </button>
                    {editingId && (
                        <button type="button" onClick={resetForm} style={{ padding: '10px', backgroundColor: '#6c757d', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>
                            Annuler
                        </button>
                    )}
                </div>
            </form>

            <hr />

            <h3>Liste des Lecteurs ({lecteurs.length})</h3>
            {lecteurs.length === 0 ? (
                <p style={{ fontStyle: 'italic', color: '#666' }}>Aucun lecteur enregistré.</p>
            ) : (
                <ul style={{ paddingLeft: '20px' }}>
                    {lecteurs.map(lec => (
                        <li key={lec.id} style={{ marginBottom: '15px', display: 'flex', justifyContent: 'space-between', alignItems: 'center', borderBottom: '1px solid #eee', paddingBottom: '10px' }}>
                            <div>
                                <b>{lec.nom} {lec.prenom}</b> (Mat: {lec.matricule}) <br />
                                <small style={{ color: '#555' }}>
                                    Email : <b>{lec.email}</b> | CNIB: {lec.cnib} | Tél: {lec.telephone} <br />
                                    Struct: {lec.structure} ({lec.fonction}) | Statut: <span style={{ color: lec.status === 'actif' ? 'green' : 'red', fontWeight: 'bold' }}>{lec.status}</span>
                                </small>
                            </div>
                            <div style={{ display: 'flex', gap: '5px' }}>
                                <button onClick={() => handleEditClick(lec)} style={{ padding: '5px 10px', backgroundColor: '#007bff', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>Modifier</button>
                                <button onClick={() => handleDelete(lec.id)} style={{ padding: '5px 10px', backgroundColor: '#dc3545', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>Supprimer</button>
                            </div>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}