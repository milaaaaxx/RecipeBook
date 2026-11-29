gsap.registerPlugin(ScrollTrigger);

gsap.utils.toArray(".recipe-card").forEach((card) => {
    gsap.from(card,  {
        y: 35,
        opacity: 0,
        duration: 0.7,
        ease: "power2.out",
        scrollTrigger: {
            trigger: card,
            start: "top 90%",
            toggleActions: "play none none none"
        }
    });
});
document.querySelectorAll(".expandable-text").forEach((section) => {
    const text =  section.querySelector(".expandable-content");
    const button = section.querySelector(".text-toggle");
    
    if (text.scrollHeight <= text.clientHeight + 1){
        return;
    }
    button.hidden = false;
    button.addEventListener("click", () => {
        const expanded = text.classList.toggle("is-expanded");
        button.textContent = expanded ? "Show less" : "Read more";
        });
});