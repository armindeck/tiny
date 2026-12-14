const themes = ["light", "dark", "obsidian", "matrix", "cyberpunk", "pink", "fuchsia"];
const themeIcons = {
  light: "🌕",
  dark: "🌑",
  obsidian: "⚫",
  matrix: "🟢",
  cyberpunk: "⚡",
  pink: "🌸",
  fuchsia: "💗",
};
const body = document.body;
const savedTheme = localStorage.getItem("theme");
const initialTheme = themes.includes(savedTheme) ? savedTheme : body.dataset.theme;
let currentTheme = themes.includes(initialTheme) ? initialTheme : "obsidian";
const themeToggle = document.querySelector("[data-theme-toggle]");

body.dataset.theme = currentTheme;

const getNextTheme = () => {
  const nextIndex = (themes.indexOf(currentTheme) + 1) % themes.length;
  return themes[nextIndex];
};

const updateThemeToggle = () => {
  if (!themeToggle) {
    return;
  }

  const nextTheme = getNextTheme();
  themeToggle.href = `?theme=${nextTheme}`;
  themeToggle.textContent = themeIcons[nextTheme];
};

const setTheme = (theme) => {
  if (!themes.includes(theme)) {
    return;
  }

  currentTheme = theme;
  body.dataset.theme = theme;
  localStorage.setItem("theme", theme);
  updateThemeToggle();
};

updateThemeToggle();

document.querySelectorAll("[data-theme-option]").forEach((link) => {
  link.addEventListener("click", (event) => {
    event.preventDefault();
    setTheme(link.dataset.themeOption);
  });
});

if (themeToggle) {
  themeToggle.addEventListener("click", (event) => {
    event.preventDefault();
    setTheme(getNextTheme());
  });
}

const fonts = ["jetbrains", "pixel", "matrix", "cyberpunk", "fira"];
const savedFont = localStorage.getItem("font");
const currentFont = fonts.includes(savedFont) ? savedFont : "jetbrains";

body.dataset.font = currentFont;

document.querySelectorAll("[data-font-option]").forEach((link) => {
  link.addEventListener("click", (event) => {
    const font = link.dataset.fontOption;
    if (fonts.includes(font)) {
      event.preventDefault();
      body.dataset.font = font;
      localStorage.setItem("font", font);
    }
  });
});

const languages = ["en", "es", "ja"];
const requestedLanguage = new URLSearchParams(window.location.search).get("lang");
const savedLanguage = localStorage.getItem("lang");
const documentLanguage = document.documentElement.lang;
const rememberLanguage = (language) => {
  localStorage.setItem("lang", language);
  const secure = window.location.protocol === "https:" ? "; Secure" : "";
  document.cookie = `tiny_lang=${language}; Path=/; Max-Age=31536000; SameSite=Lax${secure}`;
};

if (languages.includes(requestedLanguage)) {
  rememberLanguage(requestedLanguage);
} else if (languages.includes(savedLanguage)) {
  rememberLanguage(savedLanguage);
  if (savedLanguage !== documentLanguage) {
    window.location.reload();
  }
}

if (requestedLanguage !== null) {
  const url = new URL(window.location.href);
  url.searchParams.delete("lang");
  window.history.replaceState(null, "", url.href);
}

document.querySelectorAll("[data-language-option]").forEach((link) => {
  link.addEventListener("click", (event) => {
    const language = link.dataset.languageOption;
    if (languages.includes(language)) {
      event.preventDefault();
      rememberLanguage(language);

      const url = new URL(window.location.href);
      url.searchParams.delete("lang");
      window.history.replaceState(null, "", url.href);

      if (language !== documentLanguage) {
        window.location.reload();
      }
    }
  });
});
