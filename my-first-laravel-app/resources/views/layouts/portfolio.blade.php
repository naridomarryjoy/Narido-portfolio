<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parallax Portfolio</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #0f0f0f;
      color: #fff;
      overflow-x: hidden;
      background-image: url("https://scontent.fmnl8-3.fna.fbcdn.net/v/t39.30808-6/496605516_3735112546791773_9053375423761778708_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeE9T0imNvESxkUelloWJa6YS58N_TNuCC9Lnw39M24ILxTnzM45U5GE0Nv-vIJEVwbiGg2pzp3IrJlrxfId8Mty&_nc_ohc=faWAGbxZmw4Q7kNvwGju8hm&_nc_oc=AdlcgPGsGJq89pEc0PVjw4DqygdDbpwAci8xSvwA-Q3L_loI7mNxTfDxQMznzAY5hmA&_nc_zt=23&_nc_ht=scontent.fmnl8-3.fna&_nc_gid=sFtMhoLVHeeSRBejYck1vA&oh=00_Afaowkn20Hy9adWYws3ju9VOaTvS2_AM-QfyyPhZYLu6Eg&oe=68CF2C78");
      background-size: cover;
    }

    header {
      position: fixed;
      top: 0;
      width: 100%;
      padding: 20px 60px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(0,0,0,0.6);
      z-index: 1000;
    }

    header h1 {
      font-size: 50px;
      font-weight: bold;
      color: #d6caba;
    }

    header nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #d6caba;
      font-weight: 500;
      transition: color 0.3s;
      font-size: 150%;
    }

    header nav a:hover {
      color: #e0c426ff;
    }

    section {
      min-height: 100vh;
      padding: 100px 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
    }

    .hero {
      /* background: url("https://scontent.fmnl13-2.fna.fbcdn.net/v/t39.30808-6/497880959_3732951573674537_2319180196276344769_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=109&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeHAjqtKYbbXlztAO-lVhPYLTtJgZ-7DyaNO0mBn7sPJo849Q3c8x_bo99AKkyTt2DATGv56BgHCGYlwaeT5rKgE&_nc_ohc=GMAGQYiF9JkQ7kNvwHtYRGB&_nc_oc=AdkEqzAzIkH4zVwGGZiPEJMX68tbTS6I0rYsm8XVED-yYugMFfqGpFEGQNjRKiA2P-A&_nc_zt=23&_nc_ht=scontent.fmnl13-2.fna&_nc_gid=JLcsXMIXy1j-ZiTifDH5Xg&oh=00_AfZXYs8zgEesBj5YsZVI-VCOYFyFbBzxGy9wyMISfIyvVw&oe=68CF2638") no-repeat center center/cover;
      background-attachment: fixed; */
    }

    .hero h2 {
      font-size: 600%;
      animation: fadeInDown 1.2s ease;
      color: black;
    }

    .hero p {
      font-size: 35px;
      margin: 10px 0;
      animation: fadeInUp 1.5s ease;
      color: black;
    }

    @keyframes fadeInDown {
      from {opacity: 0; transform: translateY(-50px);}
      to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(50px);}
      to {opacity: 1; transform: translateY(0);}
    }

    /* Skills */
    .skills {
      width: 80%;
      margin-top: 20px;
      font-size: 35px;
      color: black;
      
    }

    .skill {
      margin: 20px 0;
      text-align: left;
      font-size: 30px;
      
    }

    .skill span {
      font-weight: bold;
      color: black;
    }

    .bar {
      height: 12px;
      width: 0;
      background: #faf9dfff;
      border-radius: 5px;
      transition: width 1.5s ease;
    }

    .projects {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 40px;
      width: 100%;
    }

    .project-card {
      background: rgba(0, 0, 0, 0.43);
      padding: 20px;
      border-radius: 10px;
      opacity: 0;
      transform: scale(0.9);
      transition: transform 0.5s, opacity 0.5s;
      font-size: 30px;


    }

    .project-card.show {
      opacity: 1;
      transform: scale(1);
    }

    footer {
      background: rgba(0,0,0,0.7);
      padding: 20px;
      text-align: center;
      color: #aaa;
    }
  </style>
</head>
<body>
  <header>
    <h1>MyPortfolio</h1>
    <nav>
      <a href="#home">Home</a>
      <a href="#skills">Skills</a>
      <a href="#projects">Projects</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <section id="home" class="hero">
    <h2>Hi, I'm <span style="color:#faf9dfff;">Marry Joy Narido</span></h2>
    <p>Front-End Developer | UI Designer | Programmer</p>
  </section>

  <section id="skills">
    <h2 style="color:#d6caba; font-size: 50px;">My Skills</h2>
    <div class="skills">
      <div class="skill">
        <span>HTML</span>
        <div class="bar" data-width="90%"></div>
      </div>
      <div class="skill">
        <span>CSS</span>
        <div class="bar" data-width="80%"></div>
      </div>
      <div class="skill">
        <span>JavaScript</span>
        <div class="bar" data-width="75%"></div>
      </div>
      <div class="skill">
        <span>React</span>
        <div class="bar" data-width="65%"></div>
      </div>
    </div>
  </section>

  <section id="projects">
    <h2 style="font-size: 50px; color:black">My Projects</h2>
    <div class="projects">
      <div class="project-card">🌐 Personal Portfolio</div>
      <div class="project-card">📱 Mobile App Design</div>
      <div class="project-card">💻 E-commerce Website</div>
      <div class="project-card">🎮 JavaScript Game</div>
    </div>
  </section>

  <section id="contact" style="color:black; font-size: 35px;" >
    <h2>Contact Me</h2>
    <p>Email: naridojoy18@gmail.com</p>
    <p>Phone: 0963971979</p>
  </section>

  <footer>
    <p>© 2025 Mrry Joy Narido | All Rights Reserved</p>
  </footer>

  <script>
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener("click", function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute("href")).scrollIntoView({
          behavior: "smooth"
        });
      });
    });

    // Animate skills when visible
    const skillBars = document.querySelectorAll(".bar");
    window.addEventListener("scroll", () => {
      skillBars.forEach(bar => {
        const pos = bar.getBoundingClientRect().top;
        if (pos < window.innerHeight - 100) {
          bar.style.width = bar.getAttribute("data-width");
        }
      });
    });

    // Reveal projects on scroll
    const cards = document.querySelectorAll(".project-card");
    window.addEventListener("scroll", () => {
      const trigger = window.innerHeight * 0.8;
      cards.forEach(card => {
        const cardTop = card.getBoundingClientRect().top;
        if (cardTop < trigger) {
          card.classList.add("show");
        }
      });
    });
  </script>
</body>
</html>
