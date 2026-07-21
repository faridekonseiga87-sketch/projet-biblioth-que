import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API = axios.create({
    baseURL: 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

export default function TestCategories() {
    const [categories, setCategories] = useState([]);
    const [libelle, setLibelle] = useState('');
    const [description, setDescription] = useState('');
    
    // NOUVEAU : État pour suivre l'ID de la catégorie en cours de modification
    const [editingId, setEditingId] = useState(null);

    useEffect(() => {
        fetchCategories();
    }, []);

    const fetchCategories = () => {
        API.get('/categories')
            .then(response => {
                const result = response.data;
                const categoriesList = Array.isArray(result) 
                    ? result 
                    : (result.data || result.categories || []);
                
                setCategories(categoriesList);
            })
            .catch(error => {
                console.error("Erreur lors de la récupération :", error);
            });
    };

    // NOUVEAU : Préparer la modification d'une catégorie
    const handleEditClick = (cat) => {
        setEditingId(cat.id);
        setLibelle(cat.libelle || '');
        setDescription(cat.description || '');
        window.scrollTo({ top: 0, behavior: 'smooth' }); // Remonter vers le formulaire
    };

    // NOUVEAU : Réinitialiser le formulaire et quitter le mode édition
    const resetForm = () => {
        setEditingId(null);
        setLibelle('');
        setDescription('');
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            if (editingId) {
                // MODIFICATION (PUT)
                const response = await API.put(`/categories/${editingId}`, {
                    libelle: libelle,
                    description: description
                });
                const updatedCategory = response.data.data || response.data;
                
                // Mettre à jour l'élément dans le state local sans recharger toute la liste
                setCategories(categories.map(cat => cat.id === editingId ? (updatedCategory.id ? updatedCategory : { ...cat, libelle, description }) : cat));
                alert("Catégorie mise à jour avec succès !");
            } else {
                // CRÉATION (POST)
                const response = await API.post('/categories', {
                    libelle: libelle,
                    code: "CAT" + Math.floor(Math.random() * 1000),
                    description: description
                });

                const newCategory = response.data.data || response.data;
                setCategories([...categories, newCategory]);
                alert("Catégorie créée avec succès !");
            }

            resetForm();
        } catch (error) {
            console.error("Erreur lors de l'enregistrement :", error.response?.data || error.message);
            const errorMessages = error.response?.data?.errors 
                ? Object.values(error.response.data.errors).flat().join('\n') 
                : (error.response?.data?.message || error.message);
            alert("Erreur lors de l'enregistrement :\n" + errorMessages);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm("Voulez-vous vraiment supprimer cette catégorie ?")) return;

        try {
            await API.delete(`/categories/${id}`);
            setCategories(categories.filter(cat => cat.id !== id));
            if (editingId === id) resetForm(); // Si on supprime celle qu'on était en train d'éditer
            alert("Catégorie supprimée avec succès !");
        } catch (error) {
            console.error("Erreur lors de la suppression :", error);
            alert("Erreur lors de la suppression.");
        }
    };

    return (
        <div style={{ maxWidth: '600px', margin: '40px auto', fontFamily: 'Arial, sans-serif', padding: '20px', border: '1px solid #ccc', borderRadius: '8px' }}>
            <h2>{editingId ? "Modifier la Catégorie" : "Gestion des Catégories"}</h2>

            <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '10px', marginBottom: '25px' }}>
                <input 
                    type="text" 
                    placeholder="Nom de la catégorie (ex: Informatique)" 
                    value={libelle} 
                    onChange={(e) => setLibelle(e.target.value)} 
                    required
                    style={{ padding: '8px', fontSize: '14px' }}
                />
                <textarea 
                    placeholder="Description de la catégorie" 
                    value={description} 
                    onChange={(e) => setDescription(e.target.value)} 
                    required
                    style={{ padding: '8px', fontSize: '14px' }}
                />
                
                <div style={{ display: 'flex', gap: '10px' }}>
                    <button type="submit" style={{ flex: 1, padding: '10px', backgroundColor: editingId ? '#ffc107' : '#28a745', color: editingId ? '#000' : '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer', fontWeight: 'bold' }}>
                        {editingId ? "Mettre à jour la catégorie" : "Ajouter la catégorie"}
                    </button>
                    {editingId && (
                        <button type="button" onClick={resetForm} style={{ padding: '10px', backgroundColor: '#6c757d', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>
                            Annuler
                        </button>
                    )}
                </div>
            </form>

            <hr />

            <h3>Liste des Catégories ({categories.length}) :</h3>
            {categories.length === 0 ? (
                <p style={{ fontStyle: 'italic', color: '#666' }}>Aucune catégorie pour le moment.</p>
            ) : (
                <ul style={{ paddingLeft: '20px' }}>
                    {categories.map(cat => (
                        <li key={cat.id} style={{ marginBottom: '15px', display: 'flex', justifyContent: 'space-between', alignItems: 'center', borderBottom: '1px solid #eee', paddingBottom: '10px' }}>
                            <div>
                                <b>[{cat.code}]</b> - {cat.libelle} <br />
                                <small style={{ color: '#555' }}>{cat.description}</small>
                            </div>
                            <div style={{ display: 'flex', gap: '5px' }}>
                                {/* BOUTON MODIFIER */}
                                <button 
                                    onClick={() => handleEditClick(cat)}
                                    style={{ padding: '5px 10px', backgroundColor: '#007bff', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}
                                >
                                    Modifier
                                </button>
                                {/* BOUTON SUPPRIMER */}
                                <button 
                                    onClick={() => handleDelete(cat.id)}
                                    style={{ padding: '5px 10px', backgroundColor: '#dc3545', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}
                                >
                                    Supprimer
                                </button>
                            </div>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}