<!--header-->
<?php require('views/partials/head.php') ?>
<!--nav bar-->
<?php require('views/partials/nav.php') ?>

    <section class="contact-us">
        <div class="container">
            <h1>Questions?</h1>

            <form method="POST" action="/create-message" class="form-contact-us">
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Name"
                    required>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Email Address"
                    required>    
                <input 
                    type="tel" 
                    id="phone" 
                    name="phone" 
                    placeholder="Phone Number"> 
                <textarea 
                    id="body" 
                    name="body" 
                    placeholder="Question/Message"
                    required>
                </textarea>
                
                <button id="form-button" type="submit">Submit</button>
            </form> 
    
            <div class="form-address">
                <span>Phone Number:</span>
                <p>555-555-5555</p>
                <span>Hours:</span> 
                <p>M-F: 9:00 AM to 5:00 PM</p>
                <span>Address:</span>
                <p>12345 Abc Street Rd.<br>
                    Suite T #9001<br>
                    City Name, STATE 91210<br>
                </p>
            </div>
        </div>
    </section>


    <!--footer-->
<?php require('views/partials/footer.php') ?>