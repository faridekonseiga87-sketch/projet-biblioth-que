import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API = axios.create({
    baseURL: 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

export default function TestOuvrages() {
    const [ouvrages, setOuvrages] = useState([]);
    const [categories, setCategories] = useState([]);

    // États du formulaire
    const [isbn, setIsbn] = useState('');
    const [titre, setTitre] = useState('');
    const [auteur, setAuteur] = useState('');
    const [code, setCode] = useState('');
    const [quantite, setQuantite] = useState(1);
    const [status, setStatus] = useState('disponible');
    const [cote, setCote] = useState('');
    const [typeDocument, setTypeDocument] = useState('livre');
    const [confidentialite, setConfidentialite] = useState('public');
    const [categorieId, setCategorieId] = useState('');

    // NOUVEAU : État pour suivre l'ID de l'ouvrage en cours de modification
    const [editingId, setEditingId] = useState(null);

    useEffect(() => {
        fetchOuvrages();
        fetchCategories();
    }, []);

    const fetchOuvrages = () => {
        API.get('/ouvrages')
            .then(response => {
                let data = response.data;
                if (data.data) data = data.data;
                setOuvrages(Array.isArray(data) ? data : []);
            })
            .catch(error => console.error("Erreur chargement ouvrages :", error));
    };

    const fetchCategories = () => {
        API.get('/categories')
            .then(response => {
                let data = response.data;
                if (data.data) data = data.data;
                const categoriesList = Array.isArray(data) ? data : [];
                setCategories(categoriesList);
                
                if (categoriesList.length > 0 && !categorieId) {
                    setCategorieId(categoriesList[0].id);
                }
            })
            .catch(error => console.error("Erreur chargement catégories :", error));
    };

    // NOUVEAU : Fonction pour préparer la modification d'un ouvrage
    const handleEditClick = (ouv) => {
        setEditingId(ouv.id);
        setIsbn(ouv.isbn || '');
        setTitre(ouv.titre || '');
        setAuteur(ouv.auteur || '');
        setCode(ouv.code || '');
        setQuantite(ouv.quantite || 1);
        setStatus(ouv.status || 'disponible');
        setCote(ouv.cote || '');
        setTypeDocument(ouv.type_document || 'livre');
        setConfidentialite(ouv.confidentialite || 'public');
        setCategorieId(ouv.categorie_id || (categories.length > 0 ? categories[0].id : ''));
        window.scrollTo({ top: 0, behavior: 'smooth' }); // Remonter vers le formulaire
    };

    // NOUVEAU : Réinitialiser le formulaire et quitter le mode édition
    const resetForm = () => {
        setEditingId(null);
        setIsbn(''); 
        setTitre(''); 
        setAuteur(''); 
        setCode('');
        setQuantite(1); 
        setCote(''); 
        setStatus('disponible');
        setTypeDocument('livre');
        setConfidentialite('public');
        if (categories.length > 0) setCategorieId(categories[0].id);
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        const payload = {
            isbn,
            titre,
            auteur,
            code,
            quantite: Number(quantite),
            status,
            cote,
            type_document: typeDocument,
            confidentialite,
            categorie_id: Number(categorieId)
        };

        try {
            if (editingId) {
                // MODIFICATION (PUT)
                await API.put(`/ouvrages/${editingId}`, payload);
                alert("Ouvrage mis à jour avec succès !");
            } else {
                // CRÉATION (POST)
                await API.post('/ouvrages', payload);
                alert("Ouvrage ajouté avec succès !");
            }

            fetchOuvrages(); // Recharger la liste
            resetForm();     // Vider le formulaire
        } catch (error) {
            console.error("Erreur détaillée :", error.response?.data);
            const errorMessages = error.response?.data?.errors 
                ? Object.values(error.response.data.errors).flat().join('\n') 
                : (error.response?.data?.message || error.message);
            alert("Erreur lors de l'enregistrement :\n" + errorMessages);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm("Voulez-vous supprimer cet ouvrage ?")) return;
        try {
            await API.delete(`/ouvrages/${id}`);
            setOuvrages(ouvrages.filter(o => o.id !== id));
            if (editingId === id) resetForm(); // Si on supprime l'élément en cours d'édition
        } catch (error) {
            console.error("Erreur suppression :", error);
        }
    };

    return (
        <div style={{ maxWidth: '700px', margin: '40px auto', fontFamily: 'Arial, sans-serif', padding: '20px', border: '1px solid #ccc', borderRadius: '8px' }}>
            <h2>{editingId ? "Modifier l'Ouvrage" : "Gestion des Ouvrages"}</h2>

            <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '10px', marginBottom: '25px' }}>
                <input type="text" placeholder="Titre" value={titre} onChange={e => setTitre(e.target.value)} required style={{ padding: '8px' }} />
                <input type="text" placeholder="Auteur" value={auteur} onChange={e => setAuteur(e.target.value)} required style={{ padding: '8px' }} />
                
                <div style={{ display: 'flex', gap: '10px' }}>
                    <input type="text" placeholder="ISBN" value={isbn} onChange={e => setIsbn(e.target.value)} required style={{ padding: '8px', flex: 1 }} />
                    <input type="text" placeholder="Code (ex: OUV01)" value={code} onChange={e => setCode(e.target.value)} required style={{ padding: '8px', flex: 1 }} />
                </div>

                <div style={{ display: 'flex', gap: '10px' }}>
                    <input type="text" placeholder="Cote (ex: 020.94)" value={cote} onChange={e => setCote(e.target.value)} required style={{ padding: '8px', flex: 1 }} />
                    <input type="number" placeholder="Quantité" value={quantite} onChange={e => setQuantite(e.target.value)} required style={{ padding: '8px', flex: 1 }} />
                </div>

                <div style={{ display: 'flex', gap: '10px' }}>
                    <select value={typeDocument} onChange={e => setTypeDocument(e.target.value)} style={{ padding: '8px', flex: 1 }}>
                        <option value="livre">livre</option>
                        <option value="memoire">memoire</option>
                        <option value="article">article</option>
                        <option value="autre">autre</option>
                    </select>

                    <select value={confidentialite} onChange={e => setConfidentialite(e.target.value)} style={{ padding: '8px', flex: 1 }}>
                        <option value="public">public</option>
                        <option value="interne">interne</option>
                        <option value="confidentiel">confidentiel</option>
                    </select>

                    <select value={status} onChange={e => setStatus(e.target.value)} style={{ padding: '8px', flex: 1 }}>
                        <option value="disponible">disponible</option>
                        <option value="emprunte">emprunté</option>
                    </select>
                </div>

                <select value={categorieId} onChange={e => setCategorieId(e.target.value)} required style={{ padding: '8px' }}>
                    <option value="">-- Sélectionnez une catégorie --</option>
                    {categories.map(cat => (
                        <option key={cat.id} value={cat.id}>{cat.libelle}</option>
                    ))}
                </select>

                <div style={{ display: 'flex', gap: '10px' }}>
                    <button type="submit" style={{ flex: 1, padding: '10px', backgroundColor: editingId ? '#ffc107' : '#28a745', color: editingId ? '#000' : '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer', fontWeight: 'bold' }}>
                        {editingId ? "Mettre à jour l'ouvrage" : "Ajouter l'ouvrage"}
                    </button>
                    {editingId && (
                        <button type="button" onClick={resetForm} style={{ padding: '10px', backgroundColor: '#6c757d', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>
                            Annuler
                        </button>
                    )}
                </div>
            </form>

            <hr />

            <h3>Liste des Ouvrages ({ouvrages.length}) :</h3>
            <ul style={{ paddingLeft: '20px' }}>
                {ouvrages.map(ouv => (
                    <li key={ouv.id} style={{ marginBottom: '15px', display: 'flex', justifyContent: 'space-between', alignItems: 'center', borderBottom: '1px solid #eee', paddingBottom: '10px' }}>
                        <div>
                            <b>{ouv.titre}</b> ({ouv.type_document}) - <i>{ouv.auteur}</i> <br />
                            <small style={{ color: '#555' }}>
                                Code: <b>{ouv.code}</b> | Cote: {ouv.cote} | Statut: {ouv.status} | Qté: {ouv.quantite}
                            </small>
                        </div>
                        <div style={{ display: 'flex', gap: '5px' }}>
                            {/* BOUTON MODIFIER */}
                            <button onClick={() => handleEditClick(ouv)} style={{ padding: '5px 10px', backgroundColor: '#007bff', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>
                                Modifier
                            </button>
                            {/* BOUTON SUPPRIMER */}
                            <button onClick={() => handleDelete(ouv.id)} style={{ padding: '5px 10px', backgroundColor: '#dc3545', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>
                                Supprimer
                            </button>
                        </div>
                    </li>
                ))}
            </ul>
        </div>
    );
}