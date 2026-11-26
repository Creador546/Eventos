/* ==========================================================================
   1. CONFIGURACIÓN DE TAILWIND CSS
   Define la paleta de colores, tipografías, bordes y espaciados del mockup.
   Debe ejecutarse después de cargar https://cdn.tailwindcss.com.
   ========================================================================== */
if (typeof tailwind !== "undefined") {
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "on-tertiary-container": "#4ebdb0",
          "tertiary": "#00312c",
          "tertiary-container": "#004942",
          "surface-container-high": "#e6e8ea",
          "outline": "#757682",
          "on-secondary-fixed": "#001a42",
          "tertiary-fixed": "#89f5e7",
          "secondary-fixed-dim": "#adc6ff",
          "secondary-fixed": "#d8e2ff",
          "on-surface": "#191c1e",
          "on-tertiary-fixed-variant": "#005049",
          "surface-tint": "#4059aa",
          "on-tertiary": "#ffffff",
          "background": "#f7f9fb",
          "surface": "#f7f9fb",
          "primary-fixed": "#dce1ff",
          "on-secondary-fixed-variant": "#004395",
          "error": "#ba1a1a",
          "inverse-primary": "#b6c4ff",
          "on-background": "#191c1e",
          "inverse-surface": "#2d3133",
          "surface-dim": "#d8dadc",
          "on-primary": "#ffffff",
          "on-error-container": "#93000a",
          "outline-variant": "#c5c5d3",
          "on-secondary-container": "#fefcff",
          "on-error": "#ffffff",
          "surface-container": "#eceef0",
          "error-container": "#ffdad6",
          "inverse-on-surface": "#eff1f3",
          "on-primary-container": "#90a8ff",
          "primary": "#00236f",
          "surface-variant": "#e0e3e5",
          "on-secondary": "#ffffff",
          "primary-container": "#1e3a8a",
          "surface-container-low": "#f2f4f6",
          "surface-bright": "#f7f9fb",
          "on-surface-variant": "#444651",
          "tertiary-fixed-dim": "#6bd8cb",
          "on-tertiary-fixed": "#00201d",
          "secondary": "#0058be",
          "surface-container-highest": "#e0e3e5",
          "on-primary-fixed": "#00164e",
          "secondary-container": "#2170e4",
          "primary-fixed-dim": "#b6c4ff",
          "surface-container-lowest": "#ffffff",
          "on-primary-fixed-variant": "#264191"
        },
        borderRadius: {
          DEFAULT: "0.25rem",
          lg: "0.5rem",
          xl: "0.75rem",
          full: "9999px"
        },
        spacing: {
          "space-md": "1rem",
          "margin": "2rem",
          "space-xs": "0.25rem",
          "gutter": "1.5rem",
          "space-lg": "1.5rem",
          "space-sm": "0.5rem",
          "space-xl": "2.5rem"
        },
        fontFamily: {
          "headline-md": ["Plus Jakarta Sans"],
          "body-lg": ["Inter"],
          "label-sm": ["Inter"],
          "body-sm": ["Inter"],
          "headline-lg-mobile": ["Plus Jakarta Sans"],
          "headline-lg": ["Plus Jakarta Sans"],
          "caption": ["Inter"],
          "label-md": ["Inter"],
          "body-md": ["Inter"]
        },
        fontSize: {
          "headline-md": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
          "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
          "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "600" }],
          "body-sm": ["12px", { lineHeight: "16px", fontWeight: "400" }],
          "headline-lg-mobile": ["24px", { lineHeight: "32px", letterSpacing: "-0.015em", fontWeight: "700" }],
          "headline-lg": ["30px", { lineHeight: "38px", letterSpacing: "-0.02em", fontWeight: "700" }],
          "caption": ["11px", { lineHeight: "14px", letterSpacing: "0.04em", fontWeight: "500" }],
          "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }],
          "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }]
        }
      }
    }
  };
}

/* ==========================================================================
   2. INTERACTIVIDAD DEL FORMULARIO DE LOGIN
   Se ejecuta cuando el HTML ya terminó de cargar (DOMContentLoaded).
   ========================================================================== */
document.addEventListener("DOMContentLoaded", function () {
  // Referencias a los elementos del formulario en el DOM
  const toggleBtn = document.getElementById("toggle-password-visibility");
  const passwordInput = document.getElementById("academic-password");
  const toggleIcon = document.getElementById("password-toggle-icon");
  const loginForm = document.getElementById("academic-login-form");
  const submitBtn = document.getElementById("submit-auth-btn");

  // 2.1 Alternar visibilidad de la contraseña (mostrar / ocultar texto)
  if (toggleBtn && passwordInput && toggleIcon) {
    toggleBtn.addEventListener("click", function () {
      const isPassword = passwordInput.getAttribute("type") === "password";
      passwordInput.setAttribute("type", isPassword ? "text" : "password");
      toggleIcon.textContent = isPassword ? "visibility_off" : "visibility";
      toggleBtn.setAttribute(
        "aria-label",
        isPassword ? "Ocultar contraseña" : "Mostrar contraseña"
      );
    });
  }

  // 2.2 Evitar doble envío al presionar "Iniciar sesión" si los campos son válidos
  if (loginForm && submitBtn) {
    loginForm.addEventListener("submit", function () {
      if (loginForm.checkValidity()) {
        submitBtn.disabled = true;
      }
    });
  }
});