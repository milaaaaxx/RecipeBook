gsap.registerPlugin(ScrollTrigger);

gsap.utils.toArray(".recipe-card").foreach((card) => {
    gsap.from(card,  {
        y: 35,
        opacity: 0,
        duraction: 0.7,
        ease: "power2.out",
        scrollTrigger: {
            trigger: card,
            start: "top 90%",
            toggleActions: "play none none none"
        }
    });
});