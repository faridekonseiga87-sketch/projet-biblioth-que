import React, { useState, useEffect } from 'react';
import axios from 'axios';

const API = axios.create({
    baseURL: 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

export default function TestEmprunts() {
    const [emprunts, setEmprunts] = useState([]);
    const [ouvrages, setOuvrages] = useState([]);
    const [lecteurs, setLecteurs] = useState([]);

    // États de saisie textuelle et d'IDs sélectionnés
    const [ouvrageSearch, setOuvrageSearch] = useState('');
    const [ouvrageId, setOuvrageId] = useState('');
    const [showOuvrageList, setShowOuvrageList] = useState(false);

    const [lecteurSearch, setLecteurSearch] = useState('');
    const [lecteurId, setLecteurId] = useState('');
    const [showLecteurList, setShowLecteurList] = useState(false);

    // Fonction utilitaire pour le format des dates
    const formatDate = (date) => date.toISOString().split('T')[0];

    const aujourdhui = new Date();
    const dansDeuxSemaines = new Date();
    dansDeuxSemaines.setDate(aujourdhui.getDate() + 14);

    const [dateEmprunt, setDateEmprunt] = useState(formatDate(aujourdhui));
    const [dateRetourPrevue, setDateRetourPrevue] = useState(formatDate(dansDeuxSemaines));

    useEffect(() => {
        fetchEmprunts();
        fetchOuvrages();
        fetchLecteurs();
    }, []);

    const handleDateEmpruntChange = (e) => {
        const nouvelleDateEmprunt = e.target.value;
        setDateEmprunt(nouvelleDateEmprunt);

        if (nouvelleDateEmprunt) {
            const d = new Date(nouvelleDateEmprunt);
            d.setDate(d.getDate() + 14);
            setDateRetourPrevue(formatDate(d));
        }
    };

    const fetchEmprunts = () => {
        API.get('/emprunts')
            .then(response => {
                let data = response.data;
                if (data.data) data = data.data;
                setEmprunts(Array.isArray(data) ? data : []);
            })
            .catch(error => console.error("Erreur chargement emprunts :", error));
    };

    const fetchOuvrages = () => {
        API.get('/ouvrages')
            .then(response => {
                let data = response.data;
                if (data.data) data = data.data;
                setOuvrages(Array.isArray(data) ? data : []);
            })
            .catch(error => console.error("Erreur chargement ouvrages :", error));
    };

    const fetchLecteurs = () => {
        API.get('/lecteurs')
            .then(response => {
                let data = response.data;
                if (data.data) data = data.data;
                setLecteurs(Array.isArray(data) ? data : []);
            })
            .catch(error => console.error("Erreur chargement lecteurs :", error));
    };

    // Filtrage des ouvrages selon la saisie
    const filteredOuvrages = ouvrages.filter(ouv => 
        ouv.titre.toLowerCase().includes(ouvrageSearch.toLowerCase())
    );

    // Filtrage des lecteurs selon la saisie (Nom, Prénom ou Matricule)
    const filteredLecteurs = lecteurs.filter(lec => 
        `${lec.nom} ${lec.prenom} ${lec.matricule}`.toLowerCase().includes(lecteurSearch.toLowerCase())
    );

    const handleSubmitEmprunt = async (e) => {
        e.preventDefault();
        if (!ouvrageId) {
            alert("Veuillez sélectionner un ouvrage valide dans la liste de suggestions.");
            return;
        }
        if (!lecteurId) {
            alert("Veuillez sélectionner un lecteur valide dans la liste de suggestions.");
            return;
        }

        try {
            await API.post('/emprunts', {
                ouvrage_id: Number(ouvrageId),
                lecteur_id: Number(lecteurId),
                utilisateur_id: 1, // ID par défaut ou utilisateur connecté
                date_emprunt: dateEmprunt,
                date_retour_prevue: dateRetourPrevue
            });

            alert("Emprunt enregistré avec succès !");
            fetchEmprunts();
            fetchOuvrages(); 
            // Réinitialiser le formulaire
            setOuvrageSearch('');
            setOuvrageId('');
            setLecteurSearch('');
            setLecteurId('');
        } catch (error) {
            console.error("Erreur emprunt :", error.response?.data);
            const msg = error.response?.data?.message || "Erreur lors de l'enregistrement de l'emprunt.";
            alert(msg);
        }
    };

    // METH ODE CORRIGEE : Appel de la bonne route PATCH '/emprunts/:id/retour'
    const handleRetourner = async (id) => {
        if (!window.confirm("Confirmer le retour de cet ouvrage ?")) return;
        try {
            await API.patch(`/emprunts/${id}/retour`);
            alert("Ouvrage retourné avec succès !");
            fetchEmprunts();
            fetchOuvrages(); 
        } catch (error) {
            console.error("Erreur lors du retour :", error);
            alert("Erreur lors du traitement du retour.");
        }
    };

    return (
        <div style={{ maxWidth: '800px', margin: '40px auto', fontFamily: 'Arial, sans-serif', padding: '20px', border: '1px solid #ccc', borderRadius: '8px', background: '#fff' }}>
            <h2>Gestion des Emprunts</h2>

            <form onSubmit={handleSubmitEmprunt} style={{ display: 'flex', flexDirection: 'column', gap: '15px', marginBottom: '25px', background: '#f9f9f9', padding: '15px', borderRadius: '6px' }}>
                <h4>Enregistrer un nouvel emprunt</h4>
                
                {/* Champ Ouvrage avec Autocomplétion */}
                <div style={{ position: 'relative' }}>
                    <label style={{ fontSize: '12px', color: '#666', display: 'block', marginBottom: '5px' }}>Ouvrage :</label>
                    <input 
                        type="text" 
                        placeholder="Tapez le titre de l'ouvrage..." 
                        value={ouvrageSearch}
                        onChange={(e) => {
                            setOuvrageSearch(e.target.value);
                            setOuvrageId('');
                            setShowOuvrageList(true);
                        }}
                        onFocus={() => setShowOuvrageList(true)}
                        required 
                        style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} 
                    />
                    {showOuvrageList && ouvrageSearch && filteredOuvrages.length > 0 && (
                        <ul style={{ position: 'absolute', top: '100%', left: 0, right: 0, background: '#fff', border: '1px solid #ccc', listStyle: 'none', padding: 0, margin: 0, maxHeight: '150px', overflowY: 'auto', zIndex: 10 }}>
                            {filteredOuvrages.map(ouv => (
                                <li 
                                    key={ouv.id} 
                                    onClick={() => {
                                        setOuvrageSearch(ouv.titre);
                                        setOuvrageId(ouv.id);
                                        setShowOuvrageList(false);
                                    }}
                                    style={{ padding: '8px', cursor: 'pointer', borderBottom: '1px solid #eee' }}
                                    onMouseEnter={(e) => e.target.style.background = '#f0f0f0'}
                                    onMouseLeave={(e) => e.target.style.background = '#fff'}
                                >
                                    <b>{ouv.titre}</b> (Stock dispo : {ouv.quantite})
                                </li>
                            ))}
                        </ul>
                    )}
                </div>

                {/* Champ Lecteur avec Autocomplétion */}
                <div style={{ position: 'relative' }}>
                    <label style={{ fontSize: '12px', color: '#666', display: 'block', marginBottom: '5px' }}>Lecteur :</label>
                    <input 
                        type="text" 
                        placeholder="Tapez le nom, prénom ou matricule du lecteur..." 
                        value={lecteurSearch}
                        onChange={(e) => {
                            setLecteurSearch(e.target.value);
                            setLecteurId('');
                            setShowLecteurList(true);
                        }}
                        onFocus={() => setShowLecteurList(true)}
                        required 
                        style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} 
                    />
                    {showLecteurList && lecteurSearch && filteredLecteurs.length > 0 && (
                        <ul style={{ position: 'absolute', top: '100%', left: 0, right: 0, background: '#fff', border: '1px solid #ccc', listStyle: 'none', padding: 0, margin: 0, maxHeight: '150px', overflowY: 'auto', zIndex: 10 }}>
                            {filteredLecteurs.map(lec => (
                                <li 
                                    key={lec.id} 
                                    onClick={() => {
                                        setLecteurSearch(`${lec.nom} ${lec.prenom} (Mat: ${lec.matricule})`);
                                        setLecteurId(lec.id);
                                        setShowLecteurList(false);
                                    }}
                                    style={{ padding: '8px', cursor: 'pointer', borderBottom: '1px solid #eee' }}
                                    onMouseEnter={(e) => e.target.style.background = '#f0f0f0'}
                                    onMouseLeave={(e) => e.target.style.background = '#fff'}
                                >
                                    <b>{lec.nom} {lec.prenom}</b> - Mat: {lec.matricule} ({lec.status})
                                </li>
                            ))}
                        </ul>
                    )}
                </div>

                <div style={{ display: 'flex', gap: '10px' }}>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666', display: 'block', marginBottom: '5px' }}>Date d'emprunt :</label>
                        <input type="date" value={dateEmprunt} onChange={handleDateEmpruntChange} required style={{ width: '100%', padding: '8px', boxSizing: 'border-box' }} />
                    </div>
                    <div style={{ flex: 1 }}>
                        <label style={{ fontSize: '12px', color: '#666', display: 'block', marginBottom: '5px' }}>Date de retour prévue (+2 semaines) :</label>
                        <input type="date" value={dateRetourPrevue} readOnly style={{ width: '100%', padding: '8px', backgroundColor: '#e9ecef', boxSizing: 'border-box' }} />
                    </div>
                </div>

                <button type="submit" style={{ marginTop: '10px', padding: '10px', backgroundColor: '#28a745', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer', fontWeight: 'bold' }}>
                    Valider l'emprunt
                </button>
            </form>

            <hr />

            <h3>Liste des Emprunts ({emprunts.length})</h3>
            {emprunts.length === 0 ? (
                <p style={{ fontStyle: 'italic', color: '#666' }}>Aucun emprunt enregistré pour le moment.</p>
            ) : (
                <ul style={{ paddingLeft: '20px' }}>
                    {emprunts.map(emp => (
                        <li key={emp.id} style={{ marginBottom: '15px', display: 'flex', justifyContent: 'space-between', alignItems: 'center', borderBottom: '1px solid #eee', paddingBottom: '10px' }}>
                            <div>
                                <b>Ouvrage :</b> {emp.ouvrage?.titre || 'Inconnu'} <br />
                                <b>Lecteur :</b> {emp.lecteur?.nom} {emp.lecteur?.prenom} <br />
                                <small style={{ color: '#555' }}>
                                    Du {emp.date_emprunt} au {emp.date_retour_prevue} | Statut: <span style={{ fontWeight: 'bold', color: emp.statut === 'en_cours' ? 'orange' : 'green' }}>{emp.statut}</span>
                                </small>
                            </div>
                            <div>
                                {emp.statut === 'en_cours' && (
                                    <button onClick={() => handleRetourner(emp.id)} style={{ padding: '6px 12px', backgroundColor: '#007bff', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer' }}>
                                        Marquer comme Rendu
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