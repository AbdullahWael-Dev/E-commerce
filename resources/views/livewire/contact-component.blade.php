    <div class="contact">
        <div class="container">
            <h1>Contact Us</h1>
            <div class="row">
                <div class="left">
                    <form wire:submit.prevent="addContact">
                        <label for="fname">First Name</label>
                        <input type="text" id="fname" name="firstname" placeholder="Your name.." wire:model="f_name">

                        <label for="lname">Last Name</label>
                        <input type="text" id="lname" name="lastname" placeholder="Your last name.." wire:model="l_name">

                        <label for="country">Country</label>
                        <input type="text" id="country" name="country"  placeholder="Your Country.." wire:model="country">

                        <label for="subject">Subject</label>
                        <textarea id="subject" name="subject" placeholder="Write something.." style="height:200px" wire:model="text"></textarea>

                        <input type="submit" value="Submit">

                    </form>
                </div>
                <div class="right">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3451.208197509407!2d31.245903914595385!3d30.11685542210426!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14586aa6f436abb9%3A0x6c7cc33a96ecdebd!2sAbou%20El-Abbas%2C%20Shubra%20Al%20Kheimah%2C%20Shubra%20El%20Kheima%201%2C%20Al%20Qalyubia%20Governorate!5e0!3m2!1sen!2seg!4v1650944624803!5m2!1sen!2seg"
                        height="300" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <br>
                    <div class="info">
                        <span><i class="fa-solid fa-square-phone"></i> +201000184623</span>
                        <br>
                        <span><i class="fa-solid fa-square-envelope"></i> online-store@gmail.com</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
