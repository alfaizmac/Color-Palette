// Global variables
let allColors = [];
let filteredColors = [];
let currentPage = 1;
let itemsPerPage = 20;
let currentFamilyFilter = "all";
let currentManufacturerFilter = "all";

// Function to fetch color data from PHP
async function fetchColorData() {
  try {
    document.getElementById("colorPalette").innerHTML =
      '<div class="loading">Loading color data...</div>';
    const response = await fetch("get_colors.php");
    allColors = await response.json();

    // Sort colors by hue first, then brightness
    allColors.sort((a, b) => {
      // First sort by color family (hue)
      const hueOrder = {
        red: 0,
        "red-orange": 1,
        orange: 2,
        "yellow-orange": 3,
        yellow: 4,
        "yellow-green": 5,
        green: 6,
        "blue-green": 7,
        blue: 8,
        "blue-violet": 9,
        violet: 10,
        "red-violet": 11,
        neutral: 12,
        other: 13,
      };

      if (hueOrder[a.family] !== hueOrder[b.family]) {
        return hueOrder[a.family] - hueOrder[b.family];
      }

      // Then sort by brightness (light to dark)
      const brightnessA = (a.red * 299 + a.green * 587 + a.blue * 114) / 1000;
      const brightnessB = (b.red * 299 + b.green * 587 + b.blue * 114) / 1000;
      return brightnessB - brightnessA;
    });

    filteredColors = [...allColors];
    populateManufacturerFilter();
    renderColorCards();
    setupFilters();
    updatePaginationControls();
  } catch (error) {
    console.error("Error fetching color data:", error);
    document.getElementById("colorPalette").innerHTML =
      '<div class="loading">Error loading color data. Please try again.</div>';
  }
}

// Function to populate manufacturer filter
function populateManufacturerFilter() {
  const manufacturerFilter = document.getElementById("manufacturerFilter");
  const manufacturers = [
    ...new Set(allColors.map((color) => color.manufacturer)),
  ].sort();

  // Clear existing options except the first one
  while (manufacturerFilter.options.length > 1) {
    manufacturerFilter.remove(1);
  }

  // Add manufacturer options
  manufacturers.forEach((manufacturer) => {
    const option = document.createElement("option");
    option.value = manufacturer;
    option.textContent = manufacturer;
    manufacturerFilter.appendChild(option);
  });
}

// Function to determine text color based on background
function getTextColor(hexColor) {
  // Convert hex to RGB
  const r = parseInt(hexColor.substr(1, 2), 16);
  const g = parseInt(hexColor.substr(3, 2), 16);
  const b = parseInt(hexColor.substr(5, 2), 16);

  // Calculate luminance
  const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;

  // Return black for light colors, white for dark colors
  return luminance > 0.5 ? "#000000" : "#FFFFFF";
}

// Function to render color cards with pagination
function renderColorCards() {
  const paletteContainer = document.getElementById("colorPalette");
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = Math.min(startIndex + itemsPerPage, filteredColors.length);
  const pageColors = filteredColors.slice(startIndex, endIndex);

  if (pageColors.length === 0) {
    paletteContainer.innerHTML =
      '<div class="loading">No colors match your filters</div>';
    return;
  }

  paletteContainer.innerHTML = "";

  pageColors.forEach((color) => {
    const textColor = getTextColor(color.hex);

    const colorCard = document.createElement("div");
    colorCard.className = "color-card";
    colorCard.dataset.family = color.family;

    colorCard.innerHTML = `
      <div class="color-display" style="background-color: ${color.hex}">
        <div class="color-swatch-palette">
          <div class="color-value" style="color: ${textColor}">
            ${color.hex}
          </div>
        </div>
      </div>
      <div class="color-details">
        <div class="color-name">${color.colorName}</div>
        <div class="color-info">
          <span class="color-info-label">Manufacturer:</span>
          <span class="color-info-value">${color.manufacturer}</span>
        </div>
        <div class="color-info">
          <span class="color-info-label">RGB:</span>
          <span class="color-info-value">${color.red}, ${color.green}, ${color.blue}</span>
        </div>

      </div>
    `;

    paletteContainer.appendChild(colorCard);
  });

  updatePaginationControls();
}

// Function to update pagination controls
function updatePaginationControls() {
  const totalPages = Math.ceil(filteredColors.length / itemsPerPage);
  const pageInfo = document.getElementById("pageInfo");
  const pageInfoBottom = document.getElementById("pageInfoBottom");

  if (pageInfo) {
    pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
  }

  if (pageInfoBottom) {
    pageInfoBottom.textContent = `Page ${currentPage} of ${totalPages}`;
  }

  // Enable/disable pagination buttons
  document.getElementById("prevPage").disabled = currentPage === 1;
  document.getElementById("prevPageBottom").disabled = currentPage === 1;
  document.getElementById("nextPage").disabled = currentPage === totalPages;
  document.getElementById("nextPageBottom").disabled =
    currentPage === totalPages;
}

// Filter functionality
function setupFilters() {
  const colorFilterButtons = document.querySelectorAll(".color-swatch-filter");
  const manufacturerFilter = document.getElementById("manufacturerFilter");
  const itemsPerPageSelect = document.getElementById("itemsPerPage");

  // Color family filter buttons
  colorFilterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      // Update active button
      colorFilterButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");

      currentFamilyFilter = button.dataset.filter;
      applyFilters();
    });
  });

  // Manufacturer filter
  manufacturerFilter.addEventListener("change", () => {
    currentManufacturerFilter = manufacturerFilter.value;
    applyFilters();
  });

  // Items per page selector
  itemsPerPageSelect.addEventListener("change", () => {
    itemsPerPage = parseInt(itemsPerPageSelect.value);
    currentPage = 1;
    renderColorCards();
  });

  // Pagination buttons
  document.getElementById("prevPage").addEventListener("click", () => {
    if (currentPage > 1) {
      currentPage--;
      renderColorCards();
    }
  });

  document.getElementById("nextPage").addEventListener("click", () => {
    const totalPages = Math.ceil(filteredColors.length / itemsPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      renderColorCards();
    }
  });

  document.getElementById("prevPageBottom").addEventListener("click", () => {
    if (currentPage > 1) {
      currentPage--;
      renderColorCards();
    }
  });

  document.getElementById("nextPageBottom").addEventListener("click", () => {
    const totalPages = Math.ceil(filteredColors.length / itemsPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      renderColorCards();
    }
  });
}

// Apply both family and manufacturer filters
function applyFilters() {
  filteredColors = allColors.filter((color) => {
    const familyMatch =
      currentFamilyFilter === "all" || color.family === currentFamilyFilter;
    const manufacturerMatch =
      currentManufacturerFilter === "all" ||
      color.manufacturer === currentManufacturerFilter;
    return familyMatch && manufacturerMatch;
  });

  currentPage = 1;
  renderColorCards();
}

// Initialize the page
document.addEventListener("DOMContentLoaded", () => {
  fetchColorData();
});
