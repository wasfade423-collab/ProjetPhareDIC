<!DOCTYPE html>
<html ateliers="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajoutez un Projet Phare</title>
    <link rel="icon" type="image/webp" href="vue/logo.webp" />
    <link rel="stylesheet" href="vue/style.css">
    <style>

    </style>
</head>

<body>
    <h2>proposition de Projet</h2>
    <form id="monFormulaire" method="POST" action="index.php?action=send" enctype="multipart/form-data">
        <?php
        if (isset($validat)) {
        ?>
            <div class="succes">
                Proposition enregistrée, Merci!
            </div>
        <?php
        }

        ?>

        <div>
            <label for="">Nom</label>
            <input type="text" name="nom" id="" value="<?= @$nom ?>">
            <span class="error-msg"><?= @$errors["nom"] ?></span>
        </div>
        <div>
            <label>Prénom</label>
            <input type="text" name="prenom" id="" value="<?= @$prenom ?>">
            <span class="error-msg"><?= @$errors["prenom"] ?></span>
        </div>


        <div>
            <label>
                <span>Atelier de Préparation</span>
                <input type="checkbox" name="ateliers[]" value="Atelier de Préparation" id="" <?= is_array(@$ateliers) && in_array("Atelier de Préparation", @$ateliers) ? "checked" : "" ?>>
            </label>
            <label>
                <span>Atelier de Génie Logiciel</span>
                <input type="checkbox" name="ateliers[]" value="Atelier de Génie Logiciel" id="" <?= is_array(@$ateliers) && in_array("Atelier de Génie Logiciel", @$ateliers) ? "checked" : "" ?>>
            </label>
            <label>
                <span>Atelier de IA</span>
                <input type="checkbox" name="ateliers[]" value="Atelier de IA" id="" <?= is_array(@$ateliers) && in_array("Atelier de IA", @$ateliers) ? "checked" : "" ?>>
            </label>
            <label>
                <span>Atelier de Cyber-Sécurité</span>
                <input type="checkbox" name="ateliers[]" value="Atelier de Cyber-Sécurité" id="" <?= is_array(@$ateliers) && in_array("Atelier de Cyber-Sécurité", @$ateliers) ? "checked" : "" ?>>
            </label>
            <span class="error-msg"><?= @$errors["ateliers"] ?></span>

        </div>



        <div>
            <label>Proposition</label>
            <p id="propositionIndice">Vous pouvez soit importer un fichier audio, soit enregistrer directement votre proposition via le microphone de votre appareil soit écris votre Proposition en texte.</p>
            <button type="button" id="buttonAudio">
                🎤 Enregistrez...
            </button>
            <div id="audioPlayback"></div>
            <label>Importer un audio</label>
            <input type="file" name="Proposition" id="PropositionImporte" accept="audio/*" capture="microphone">
            <span class="error-msg"><?= @$errors["audio"] ?></span>
        </div>
        <div>
            <label>Texte</label>
            <textarea id="PropositionTexte" name="Proposition" style="resize:vertical;"><?= @$PropositionTexte ?></textarea>
            <span class="error-msg"><?= @$errors["PropositionTexte"] ?></span>
        </div>

        <div class="container-buttons">
            <button type="submit" class="btn-submit">Envoyer</button>
            <a href="index.php?action=login" class="btn-list">Voir la liste</a>
        </div>

    </form>

    <script>
        const buttonAudio = document.getElementById('buttonAudio');
        const audioPlayback = document.getElementById('audioPlayback');
        const PropositionTexte = document.getElementById('PropositionTexte');
        const PropositionImporte = document.getElementById('PropositionImporte');
        const monFormulaire = document.getElementById('monFormulaire');

        PropositionTexte.addEventListener('input', () => {
            if (PropositionTexte.value.trim() !== "") {
                PropositionImporte.disabled = true;
                buttonAudio.disabled = true;
            } else {
                PropositionImporte.disabled = false;
                buttonAudio.disabled = false;
            }
        });

        PropositionImporte.addEventListener('change', () => {
            if (PropositionImporte.files.length > 0) {
                PropositionTexte.disabled = true;
                buttonAudio.disabled = true;
            } else {
                PropositionTexte.disabled = false;
                buttonAudio.disabled = false;
            }
        });

        function auDemarrageEnregistrement() {
            PropositionTexte.disabled = true;
            PropositionImporte.disabled = true;
        }

        function auResetDeLAudio() {
            audioPlayback.innerHTML = "";
            PropositionTexte.disabled = false;
            PropositionImporte.disabled = false;
            buttonAudio.disabled = false;
            audioBlob = null;
        }

        let mediaRecorder;
        let audioChunks = [];
        let isRecording = false;
        let audioBlob = null;

        buttonAudio.addEventListener('click', async () => {
            if (!isRecording) {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        audio: true
                    });
                    mediaRecorder = new MediaRecorder(stream);
                    audioChunks = [];

                    mediaRecorder.ondataavailable = (event) => {
                        audioChunks.push(event.data);
                    };

                    mediaRecorder.onstop = () => {
                        audioBlob = new Blob(audioChunks, {
                            type: 'audio/mp3'
                        });
                        const audioUrl = URL.createObjectURL(audioBlob);
                        audioPlayback.innerHTML = `<audio src="${audioUrl}" controls></audio>`;
                    };

                    mediaRecorder.start();
                    isRecording = true;

                    auDemarrageEnregistrement();

                    buttonAudio.innerText = "🛑 Arrêter l'enregistrement";
                    buttonAudio.style.backgroundColor = "#10b981";
                } catch (err) {
                    alert("Impossible d'accéder au micro : " + err.message);
                }
            } else {
                mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(track => track.stop());

                isRecording = false;

                buttonAudio.innerText = "🎤 Enregistrez...";
                buttonAudio.style.backgroundColor = "";
            }
        });

        // monFormulaire.addEventListener('submit', (e) => {
        //     e.preventDefault();

        //     const formData = new FormData(monFormulaire);

        //     if (audioBlob) {
        //         formData.append('PropositionAudio', audioBlob, `enregistrement${Date.now()}.mp3`);
        //     }
        //     fetch('index.php?action=send', {
        //             method: 'POST',
        //             body: formData
        //         })
        //         .then(response => response.text())
        //         .then(data => {
        //             console.log('Envoi réussi !');
        //         })
        //         .catch(error => {
        //             console.log('Erreur lors de l\'envoi du formulaire :', error);
        //         });
        // });
    </script>
</body>

</html>