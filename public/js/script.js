// SMOOTH SCROLL
const enlacesInternos = document.querySelectorAll('a[href^="#"]');
enlacesInternos.forEach((enlace) => {
  enlace.addEventListener("click", function (event) {
    event.preventDefault();

    const id = this.getAttribute("href");
    const elementoDestino = document.querySelector(id);

    elementoDestino.scrollIntoView({
      behavior: "smooth",
    });
  });
});

// accordion
const accordionContent = document.querySelectorAll(".accordion__item");
accordionContent.forEach((item, index) => {
  item.setAttribute("id", `accordion-item-${index + 1}`);
});

// Setup section title element with accessibility attributes and toggle functionality
accordionContent.forEach((item, index) => {
  item.setAttribute("aria-controls", `accordion-item-${index + 1}`);
  item.setAttribute("aria-expanded", "true");
  let icon = item.querySelector(".accordion__title div span");
  let currentIconClass = icon.classList;
  item.addEventListener("click", () => {
    const expanded = item.getAttribute("aria-expanded") === "true";
    iconStyle = expanded ? "close" : "open";
    item.setAttribute("aria-expanded", `${!expanded}`);
    icon.classList.replace(currentIconClass[0], iconStyle);
  });
});
