   <!-- Hero Section -->
    <section id="Home" class="hero section dark-background">

    <img src="assets/Images/Wed1.jpg" data-aos="fade-in">

                <div class="container">
                    <div class="row">
                    <div class="col-lg-10">
                        <h2 data-aos="fade-up" data-aos-delay="100">Golden Hour Weddings</h2>
                        <p data-aos="fade-up" data-aos-delay="200">"Let us bring your vision to life with care and creativity."</p>
                        <p data-aos="fade-up" data-aos-delay="300">
                        <button type="button" class="stylish-button" onclick="location.href='login'" aria-label="Get Started Now">
                    <span class="button-text">Get Started Now!</span>
                    <svg class="button-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </p>
          </div>
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->
<style>

.stylish-button {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px 32px;
    background: linear-gradient(135deg,rgb(255, 236, 126),rgb(255, 197, 91));
    color: #000;
    border: none;
    border-radius: 50px;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 165, 0, 0.3);
    text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
}

.stylish-button:hover {
    background: linear-gradient(135deg,rgb(255, 231, 167),rgb(255, 186, 101));
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 6px 20px rgba(255, 165, 0, 0.4);
}

.button-text {
    margin-right: 12px;
}

.button-icon {
    width: 24px;
    height: 24px;
    transition: transform 0.3s ease;
}

.stylish-button:hover .button-icon {
    transform: translateX(6px);
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 165, 0, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(255, 165, 0, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 165, 0, 0);
    }
}

.stylish-button:focus {
    outline: none;
    animation: pulse 1.5s infinite;
}
</style>