-- Introduit les visuels uniquement sur les fiches de démonstration sans photo personnalisée.
UPDATE produit AS p
JOIN (
    SELECT 'TS-00001' AS reference, 'PC portable' AS designation, 'Lenovo' AS marque, 'pc-portable.webp' AS fichier
    UNION ALL SELECT 'TS-00002', 'Imprimante', 'Canon', 'imprimante.webp'
    UNION ALL SELECT 'TS-00003', 'Écran 24 pouces', 'Samsung', 'ecran-24-pouces.webp'
    UNION ALL SELECT 'TS-00004', 'Souris sans fil', 'Logitech', 'souris-sans-fil.webp'
    UNION ALL SELECT 'TS-00005', 'Clavier USB', 'HP', 'clavier-usb.webp'
    UNION ALL SELECT 'TS-00006', 'Casque audio', 'JBL', 'casque-audio.webp'
) AS demo ON p.reference = demo.reference AND p.designation = demo.designation AND p.marque = demo.marque
SET p.photo = CONCAT('assets/produits-demo/', demo.fichier)
WHERE p.photo IN ('', 'assets/produit.svg');
