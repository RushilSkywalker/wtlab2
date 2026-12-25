// Printing and submitting are separate actions. Only PHP can issue a slip.
document.querySelector("#print")?.addEventListener("click", () => window.print());
document.querySelector("#back")?.addEventListener("click", (event) => {
  if (document.referrer === location.origin + "/") {
    event.preventDefault();
    history.back();
  }
});

if (window.jQuery) {
  const $form = $("#registration");
  const $help = $("#help");
  $help.prop("hidden", false).on("click", () => $("dialog")[0].showModal());

  const messages = {
    name: "Enter your full name using at least one letter.",
    usn: "Use 3–24 letters, numbers or hyphens. Start with a letter or number.",
    email: "Enter a valid email address, such as you@example.com.",
    phone: "Enter 10 digits starting with 6, 7, 8 or 9.",
    college: "Enter your college name.",
    year: "Choose your year of study.",
    workshop: "Choose a workshop.",
    mode: "Select an attendance mode."
  };

  function validate(field) {
    const $field = $(field);
    const group = field.type === "radio";
    const $controls = group ? $form.find(":radio") : $field;
    const $container = $field.closest(group ? "fieldset" : "label");
    const id = field.name + "-error";
    const needsLetter = ["name", "college"].includes(field.name);
    const valid = field.validity.valid && (!needsLetter || /\p{L}/u.test(field.value));

    $container.find(".error").remove();
    if (valid) {
      $controls.removeAttr("aria-invalid aria-describedby");
    } else {
      $controls.attr({ "aria-invalid": "true", "aria-describedby": id });
      $("<span>", { class: "error", id, text: messages[field.name] }).appendTo($container);
    }
    return valid;
  }

  // Keep native validation if the script is unavailable.
  $form.prop("noValidate", true);
  $form.on("input change", "input, select", function () {
    if (this.hasAttribute("aria-invalid")) validate(this);
    $("#feedback").empty();
  });

  $form.on("submit", function (event) {
    let firstInvalid;
    $(this).find("input:not(:radio), select, :radio:first").each(function () {
      if (this.type === "text" || this.type === "email" || this.type === "tel") {
        this.value = this.value.trim();
      }
      if (!validate(this) && !firstInvalid) firstInvalid = this;
    });
    if (firstInvalid) {
      event.preventDefault();
      $("#feedback").text("Please correct the highlighted fields.");
      firstInvalid.focus();
    }
  });
}
