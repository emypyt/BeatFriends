<?php require_once('./utils/header.php'); ?>

<main>
        <section class="contact-form">
            <h1>Contact</h1>
            <form id="contactForm" action="https://formsubmit.co/leia.quilichini@gmail.com" method="POST">
                <label for="name">Name :
                    <input type="text" id="name" name="name" required />
                </label>

                <label for="message">Message :
                    <textarea id="message" name="message" rows="4" required></textarea>
                </label>

                <button type="submit" class="bouton">Send</button>

                <input type="hidden" name="subject" value="New message from your website">
                <input type="hidden" name="_captcha" value="false">
                <input type="hidden" name="_next" value=""><!-- il fau tmettre une url-->
            </form>

        </section>
            </main>

<?php require_once('./utils/footer.php'); ?>
