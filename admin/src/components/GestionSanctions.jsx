import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API = axios.create({
    baseURL: 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

export default function GestionSanctions() {
    const [sanctions, setSanctions] = useState([]);

    useEffect(() => {
        fetchSanctions();
    }, []);

    const fetchSanctions = () => {
        API.get('/sanctions')
            .then(response => {
                let data = response.data;
                if (data.data) data = data.data;
                setSanctions(Array.isArray(data) ? data : []);
            })
            .catch(error => console.error("Erreur chargement sanctions :", error));
    };

    const handleLeverSanction = async (id) => {
        if (!window.confirm("Voulez-vous vraiment lever cette sanction ?")) return;
        try {
            await API.patch(`/sanctions/${id}/lever`);
            alert("Sanction levée avec succès !");
            fetchSanctions();
        } catch (error) {
            console.error("Erreur lors de la levée de la sanction :", error);
            alert("Erreur lors du traitement.");
        }
    };

    return (
        <div style={{ maxWidth: '800px', margin: '40px auto', fontFamily: 'Arial, sans-serif', padding: '20px', border: '1px solid #ccc', borderRadius: '8px', background: '#fff' }}>
            <h2>Gestion des Sanctions et Retards</h2>

            <h3>Liste des Sanctions ({sanctions.length})</h3>
            {sanctions.length === 0 ? (
                <p style={{ fontStyle: 'italic', color: '#666' }}>Aucune sanction enregistrée pour le moment.</p>
            ) : (
                <ul style={{ paddingLeft: '20px' }}>
                    {sanctions.map(s => (
                        <li key={s.id} style={{ marginBottom: '15px', display: 'flex', justifyContent: 'space-between', alignItems: 'center', borderBottom: '1px solid #eee', paddingBottom: '10px' }}>
                            <div>
                                <b>Motif :</b> {s.motif} <br />
                                <b>Ouvrage :</b> {s.emprunt?.ouvrage?.titre || 'Inconnu'} <br />
                                <b>Lecteur :</b> {s.emprunt?.lecteur?.nom} {s.emprunt?.lecteur?.prenom} <br />
                                <small style={{ color: '#555' }}>
                                    Du {s.date_debut} au {s.date_fin_prevue} | Statut: <span style={{ fontWeight: 'bold', color: s.statut_sanction === 'en_cours' ? 'red' : 'green' }}>{s.statut_sanction}</span>
                                </small>
                            </div>
                            <div>
                                {s.statut_sanction === 'en_cours' && (
                                    <button onClick={() => handleLeverSanction(s.id)} style={{ padding: '6px 12px', backgroundColor: '#ffc107', color: '#000', border: 'none', borderRadius: '4px', cursor: 'pointer', fontWeight: 'bold' }}>
                                        Lever la sanction
                                    </button>
                                )}
                            </div>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}