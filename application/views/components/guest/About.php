<?php
$cards = array(
    array(
        'icon' => 'bi-heart',
        'title' => 'Our Mission',
        'text' =>
            'Turning your dream wedding into reality with expert planning and personal touches that reflect your unique love story.',
    ),
    array(
        'icon' => 'bi-stars',
        'title' => 'Our Commitment',
        'text' =>
            'Dedicated to creating unforgettable celebrations, we handle every detail so you can enjoy every moment.',
    ),
    array(
        'icon' => 'bi-brush',
        'title' => 'Our Approach',
        'text' => 'From elegant designs to seamless execution, we craft weddings that leave lasting impressions.',
    ),
    array(
        'icon' => 'bi-gem',
        'title' => 'Our Passion',
        'text' =>
            'Passionate about making your special day extraordinary, we combine creativity, care, and professionalism.',
    ),
); ?>

<!-- About Section -->
<section id="About" class="bg-gray-50 py-16">
  <div class="container mx-auto px-6 lg:px-20" data-aos="fade-up">

    <div class="flex flex-col xl:flex-row items-start gap-12 xl:gap-20">

      <!-- Left: Icon Boxes Grid -->
      <div class="xl:w-7/12 grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
        <?php foreach ($cards as $index => $card): ?>
          <div data-aos="fade-up" data-aos-delay="<?= 200 + $index * 100 ?>">
            <div class="flex gap-4 p-6 md:p-8 rounded-[0.75rem] shadow-lg h-full
                        transition duration-300 ease-in-out
                        hover:shadow-xl hover:scale-[1.03]"
                 style="color: black;">
              <div class="flex-shrink-0 text-yellow-400 text-3xl md:text-4xl">
                <i class="bi <?= $card['icon'] ?>"></i>
              </div>
              <div>
                <h3 class="text-lg md:text-xl text-black font-bold mb-2 md:mb-3"><?= $card['title'] ?></h3>
                <p class="text-sm md:text-base mb-0"><?= $card['text'] ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Right: Main Content -->
      <div class="xl:w-5/12" data-aos="fade-left" data-aos-delay="100">
        <span class="text-yellow-400 uppercase font-semibold text-sm tracking-wider mb-3 block">
          About Us
        </span>

        <h1 class="text-4xl sm:text-5xl font-light mt-2 mb-6 leading-tight text-gray-900">
          Memories That Last Forever
        </h1  >

        <p class="text-gray-700 leading-relaxed text-lg sm:text-xl mb-6">
          At <strong class="font-semibold text-gray-900">LARAWAN</strong>, we believe every love story is unique and deserves a celebration as magical as the journey it represents. With a passion for elegance, creativity, and heartfelt connections, our team is dedicated to turning your dream wedding into a stunning reality.
        </p>

        <a href="#Contact" class="stylish-button" aria-label="Plan Your Wedding">
            <span class="button-text">Plan with us</span>
            <i class="bi bi-arrow-right button-icon"></i>
        </a>
      </div>

    </div>

  </div>
</section>

<style>
/* CTA Button */
.stylish-button {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 16px 36px;
    background: linear-gradient(135deg, #ffec7e, #ffc55b);
    color: #1a1b30;
    font-size: 18px;
    font-weight: 700;
    border-radius: 50px;
    text-decoration: none;
    overflow: hidden;
    transition: all 0.3s ease;
    z-index: 0;
}

.stylish-button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 300%;
    height: 300%;
    background: rgba(255, 197, 91, 0.4);
    border-radius: 50%;
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.6s ease, opacity 0.6s ease;
    z-index: 0;
}

.stylish-button:hover::before {
    transform: translate(-50%, -50%) scale(1);
    opacity: 0.5;
}

.stylish-button:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 25px rgba(255, 197, 91, 0.4);
    background: linear-gradient(135deg, #fff1a8, #ffba65);
}

.button-text,
.button-icon {
    position: relative;
    z-index: 1;
}

.button-text { margin-right: 10px; }

.button-icon {
    width: 20px;
    height: 20px;
    transition: transform 0.3s ease;
}

.stylish-button:hover .button-icon { transform: translateX(6px); }

/* Cards hover with pseudo-element glow */
.card-hover {
    position: relative;
    background-color: #1a1b30;
    border-radius: 1.25rem;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card-hover::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 200%;
    height: 200%;
    background: rgba(255, 197, 91, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.6s ease, opacity 0.6s ease;
    z-index: 0;
}

.card-hover:hover::before {
    transform: translate(-50%, -50%) scale(1);
    opacity: 0.5;
}

.card-hover:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 25px rgba(255, 197, 91, 0.4);
}

.card-hover > * {
    position: relative;
    z-index: 1; /* ensures text & icon stay above glow */
}
</style>
