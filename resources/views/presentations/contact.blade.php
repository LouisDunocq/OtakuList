<x-layout.app>

    @vite(['/resources/css/contact.css'])
    <section class="pageContact">
        <h1>Nous contacter <3</h1>

        <h3>Un avis ? Un conseil ? Une suggestion ?</h3>
        <h3>Rempli le formulaire si dessous !</h3>

        <section class="formulaire">
            <form>
                <div class="controls">
                    <p>Nom/Pseudo : </p>
                    <input type="text" id="nom/pseudo" />
                    <p>Titre du sujet : </p>
                    <input type="text" id="titre" />
                    <p>Description/détail (facultatif) : </p>
                    <input type="text" id="description/détail" />

                    <div class="conditions">
                        <input type="checkbox" id="conditionUtilisation" name="conditionUtilisation" />
                        <p>En cochant cette case, vous affirmez avoir lu et accepté nos conditions d'utilisations</p>
                    </div>

                    <input type="reset" value="Réinitialiser" class="styleButton"/>
                    <input type="submit" value="Envoyer" class="styleButton"/>

                </div>
            </form>
        </section>

    </section>




</x-layout.app>
