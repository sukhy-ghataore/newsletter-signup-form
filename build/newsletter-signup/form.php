<?php

$heading = $attributes["heading"] ?? "Subscribe Now"; ?>
<div <?php echo get_block_wrapper_attributes(); ?>>
    <div class="inner">
        <h2><?php echo $heading; ?></h2>
        <form class="newsletter-signup-form">
            <label data-field="firstname">
                <span class="label">Firstname</span>
                <input 
                    type="text" 
                    name="firstname" 
                    class="newsletter-signup-input" 
                    placeholder="Enter your firstname"
                />
            </label>
            <label data-field="surname">
                <span class="label">Surname</span>
                <input 
                    type="text" 
                    name="surname" 
                    class="newsletter-signup-input" 
                    placeholder="Enter your surname"
                />
            </label>
            <label data-field="email">
                <span class="label">Email Address</span>
                <input 
                    type="email" 
                    name="email" 
                    class="newsletter-signup-input" 
                    placeholder="Enter your email address"
                />
            </label>
            <button type="submit" class="newsletter-signup-button">Subscribe</button>
        </form>
    </div>
</div>