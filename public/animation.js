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




const suggestButton = document.querySelector("#suggest-recipe");
const suggestionBox = document.querySelector("#suggestion");
const recipeForm = document.querySelector(".recipe-form");

async function getThreeMeals() {
    const recentIds = new Set(
        JSON.parse(sessionStorage.getItem("recentMealIds") || "[]")
    );
    const meals = [];
    let attemps = 0;

    while (meals.length < 3 && attemps < 15){
        const response = await fetch(
            "https://www.themealdb.com/api/json/v1/1/random.php"
        );
         if(!response.ok) {
            throw new Error("The recipe request failed.")
        }
        const data = await response.json();
        const meal = data.meals?.[0];

        if (meal && !recentIds.has(meal.idMeal)) {
            meals.push(meal);
            recentIds.add(meal.idMeal);
        }
        attemps ++;
    }
    sessionStorage.setItem(
        "recentMealIds",
        JSON.stringify([...recentIds].slice(-15))
    );
    return meals;
}

function showmeal(meal) {
    const card = document.createElement("article");
    card.className = "suggestion-card";

    const title = document.createElement("h3");
    title.textContent = meal.strMeal;

    const imageButton = document.createElement("button");
    imageButton.type = "button";
    imageButton.className = "suggestion-image-button";
    imageButton.setAttribute(
        "aria-label",
         `Add ${meal.strMeal} to saved recipes`
    );
    const image = document.createElement("img");
    image.src = meal.strMealThumb;
    image.alt = `Photo of ${meal.strMeal}`;
    imageButton.append(image);

    const details = document.createElement("p");
    details.textContent = `${meal.strCategory || "Recipe"} · ${meal.strArea || "Cuisine"}`;

    imageButton.addEventListener("click", () =>  {
        const ingredients = [];
        
        for (let number = 1; number <= 20; number++) {
            const ingredient = meal[`strIngredient${number}`]?.trim();
            const measure = meal[`strMeasure${number}`]?.trim();

            if (ingredient) {
                ingredients.push(
                     `${measure ? measure + " " : ""}${ingredient}`
                );
            }
        }
        recipeForm.elements.name.value = meal.strMeal;
        recipeForm.elements.description.value = 
         `${meal.strCategory || "Recipe"} · ${meal.strArea || ""}`;
         recipeForm.elements.ingredients.value = ingredients.join("\n");
         recipeForm.elements.instructions.value = meal.strInstructions || "";
         recipeForm.elements.category.value = meal.strCategory  || "";

         history.replaceState(null, "", window.location.pathname);

         recipeForm.requestSubmit();
    });
    
     card.append(title,imageButton,details);
     suggestionBox.append(card);
}

async function LoadSuggestions() {
    suggestionBox.textContent = "Loading Recipe Ideas..."

    try{
        const meals = await getThreeMeals();
        suggestionBox.replaceChildren();
        
        meals.forEach(showmeal);

        if (meals.length < 3) {
            suggestionBox.textContent = "Could not find 3 different recipes. Try Again.";
        }

    } catch (error) {
        suggestionBox. textContent = "Could not load recipe ideas.....";
        console.error(error);
    }
}

suggestButton.addEventListener("click", LoadSuggestions);
LoadSuggestions();
