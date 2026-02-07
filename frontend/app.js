// Configuration de l'API
const API_URL = "http://localhost:8000/index.php";

let currentPage = 1;
let moviesData = [];
let allMoviesData = [];
let roomsData = [];
let screeningsData = [];

// NAVIGATION

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".nav-btn").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const section = e.target.dataset.section;
      switchSection(section);
    });
  });

  loadMovies();
  loadAllMovies();
  loadRooms();
  loadScreenings();
});

function switchSection(section) {
  document
    .querySelectorAll(".nav-btn")
    .forEach((btn) => btn.classList.remove("active"));
  document
    .querySelectorAll(".content-section")
    .forEach((sec) => sec.classList.remove("active"));

  document.querySelector(`[data-section="${section}"]`).classList.add("active");
  document.getElementById(section).classList.add("active");
}

// GESTION DES FILMS

async function loadMovies(page = 1) {
  try {
    const response = await fetch(
      `${API_URL}?action=list_movies&page=${page}&limit=10`,
    );
    const data = await response.json();

    moviesData = data.data;
    displayMovies(data.data);
    displayMoviesPagination(data.meta);
    currentPage = page;
  } catch (error) {
    console.error("Erreur lors du chargement des films:", error);
    showError("moviesList", "Erreur lors du chargement des films");
  }
}

async function loadAllMovies() {
  try {
    const response = await fetch(`${API_URL}?action=list_movies&limit=1000`);
    const data = await response.json();
    allMoviesData = data.data;
    updateMovieSelects();
  } catch (error) {
    console.error("Erreur lors du chargement de tous les films:", error);
  }
}

function displayMovies(movies) {
  const container = document.getElementById("moviesList");

  if (movies.length === 0) {
    container.innerHTML = '<p class="loading">Aucun film trouvé</p>';
    return;
  }

  container.innerHTML = movies
    .map(
      (movie) => `
        <div class="item-card">
            <h3>${movie.title}</h3>
            <p><strong>Réalisateur:</strong> ${movie.director}</p>
            <p><strong>Genre:</strong> ${movie.genre}</p>
            <p><strong>Durée:</strong> ${movie.duration} minutes</p>
            <p><strong>Année:</strong> ${movie.release_year}</p>
            <p><strong>Description:</strong> ${movie.description}</p>
            <div class="actions">
                <button class="btn-edit" onclick="editMovie(${movie.id})">Modifier</button>
                <button class="btn-delete" onclick="deleteMovie(${movie.id})">Supprimer</button>
            </div>
        </div>
    `,
    )
    .join("");
}

function displayMoviesPagination(meta) {
  const container = document.getElementById("moviesPagination");

  container.innerHTML = `
        <button onclick="loadMovies(${meta.page - 1})" ${meta.page === 1 ? "disabled" : ""}>Précédent</button>
        <span>Page ${meta.page} / ${meta.pages}</span>
        <button onclick="loadMovies(${meta.page + 1})" ${meta.page === meta.pages ? "disabled" : ""}>Suivant</button>
    `;
}

function showAddMovieForm() {
  document.getElementById("movieFormTitle").textContent = "Ajouter un film";
  document.getElementById("movieFormElement").reset();
  document.getElementById("movieId").value = "";
  document.getElementById("movieForm").style.display = "block";
}

function cancelMovieForm() {
  document.getElementById("movieForm").style.display = "none";
  document.getElementById("movieFormElement").reset();
}

function editMovie(id) {
  const movie = moviesData.find((m) => m.id == id);
  if (!movie) return;

  document.getElementById("movieFormTitle").textContent = "Modifier le film";
  document.getElementById("movieId").value = movie.id;
  document.getElementById("movieTitle").value = movie.title;
  document.getElementById("movieDescription").value = movie.description;
  document.getElementById("movieDuration").value = movie.duration;
  document.getElementById("movieYear").value = movie.release_year;
  document.getElementById("movieGenre").value = movie.genre;
  document.getElementById("movieDirector").value = movie.director;
  document.getElementById("movieForm").style.display = "block";
}

document
  .getElementById("movieFormElement")
  .addEventListener("submit", async (e) => {
    e.preventDefault();

    const id = document.getElementById("movieId").value;
    const data = {
      title: document.getElementById("movieTitle").value,
      description: document.getElementById("movieDescription").value,
      duration: parseInt(document.getElementById("movieDuration").value),
      release_year: parseInt(document.getElementById("movieYear").value),
      genre: document.getElementById("movieGenre").value,
      director: document.getElementById("movieDirector").value,
    };

    try {
      let response;
      if (id) {
        response = await fetch(`${API_URL}?action=update_movie&id=${id}`, {
          method: "PUT",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });
      } else {
        response = await fetch(`${API_URL}?action=create_movie`, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });
      }

      const result = await response.json();

      if (response.ok) {
        alert(result.message);
        cancelMovieForm();
        loadMovies(currentPage);
        loadAllMovies();
      } else {
        alert("Erreur: " + result.error);
      }
    } catch (error) {
      console.error("Erreur:", error);
      alert("Erreur lors de l'enregistrement du film");
    }
  });

async function deleteMovie(id) {
  if (!confirm("Êtes-vous sûr de vouloir supprimer ce film ?")) return;

  try {
    const response = await fetch(`${API_URL}?action=delete_movie&id=${id}`, {
      method: "DELETE",
    });

    const result = await response.json();

    if (response.ok) {
      alert(result.message);
      loadMovies(currentPage);
      loadAllMovies();
    } else {
      alert("Erreur: " + result.error);
    }
  } catch (error) {
    console.error("Erreur:", error);
    alert("Erreur lors de la suppression du film");
  }
}

// GESTION DES SALLES

async function loadRooms() {
  try {
    const response = await fetch(`${API_URL}?action=list_rooms`);
    roomsData = await response.json();
    displayRooms(roomsData);
    updateRoomSelects();
    if (screeningsData.length > 0) {
      displayScreenings(screeningsData);
    }
  } catch (error) {
    console.error("Erreur lors du chargement des salles:", error);
    showError("roomsList", "Erreur lors du chargement des salles");
  }
}

function displayRooms(rooms) {
  const container = document.getElementById("roomsList");

  if (rooms.length === 0) {
    container.innerHTML = '<p class="loading">Aucune salle trouvée</p>';
    return;
  }

  container.innerHTML = rooms
    .map(
      (room) => `
        <div class="item-card">
            <h3>${room.name}</h3>
            <p><strong>Type:</strong> ${room.type}</p>
            <p><strong>Capacité:</strong> ${room.capacity} places</p>
            <p><strong>Statut:</strong> <span class="badge ${room.active == 1 ? "badge-active" : "badge-inactive"}">
                ${room.active == 1 ? "Active" : "Inactive"}
            </span></p>
            <div class="actions">
                <button class="btn-edit" onclick="editRoom(${room.id})">Modifier</button>
                <button class="btn-delete" onclick="deleteRoom(${room.id})">${room.active == 1 ? "Désactiver" : "Supprimer"}</button>
            </div>
        </div>
    `,
    )
    .join("");
}

function showAddRoomForm() {
  document.getElementById("roomFormTitle").textContent = "Ajouter une salle";
  document.getElementById("roomFormElement").reset();
  document.getElementById("roomId").value = "";
  document.getElementById("roomActive").checked = true;
  document.getElementById("roomForm").style.display = "block";
}

function cancelRoomForm() {
  document.getElementById("roomForm").style.display = "none";
  document.getElementById("roomFormElement").reset();
}

function editRoom(id) {
  const room = roomsData.find((r) => r.id == id);
  if (!room) return;

  document.getElementById("roomFormTitle").textContent = "Modifier la salle";
  document.getElementById("roomId").value = room.id;
  document.getElementById("roomName").value = room.name;
  document.getElementById("roomCapacity").value = room.capacity;
  document.getElementById("roomType").value = room.type;
  document.getElementById("roomActive").checked = room.active == 1;
  document.getElementById("roomForm").style.display = "block";
}

document
  .getElementById("roomFormElement")
  .addEventListener("submit", async (e) => {
    e.preventDefault();

    const id = document.getElementById("roomId").value;
    const data = {
      name: document.getElementById("roomName").value,
      capacity: parseInt(document.getElementById("roomCapacity").value),
      type: document.getElementById("roomType").value,
      active: document.getElementById("roomActive").checked ? 1 : 0,
    };

    try {
      let response;
      if (id) {
        response = await fetch(`${API_URL}?action=update_room&id=${id}`, {
          method: "PUT",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });
      } else {
        response = await fetch(`${API_URL}?action=create_room`, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });
      }

      const result = await response.json();

      if (response.ok) {
        alert(result.message);
        cancelRoomForm();
        loadRooms();
      } else {
        alert("Erreur: " + result.error);
      }
    } catch (error) {
      console.error("Erreur:", error);
      alert("Erreur lors de l'enregistrement de la salle");
    }
  });

async function deleteRoom(id) {
  const room = roomsData.find((r) => r.id == id);
  if (!room) return;

  if (room.active == 0) {
    if (
      !confirm(
        "Cette salle est déjà désactivée. Voulez-vous la supprimer définitivement ?",
      )
    )
      return;

    try {
      const response = await fetch(`${API_URL}?action=delete_room&id=${id}`, {
        method: "DELETE",
      });

      const result = await response.json();

      if (response.ok) {
        alert(result.message);
        loadRooms();
      } else {
        alert("Erreur: " + result.error);
      }
    } catch (error) {
      console.error("Erreur:", error);
      alert("Erreur lors de la suppression de la salle");
    }
  } else {
    if (
      !confirm(
        "Êtes-vous sûr de vouloir désactiver cette salle ? Les séances associées seront masquées.",
      )
    )
      return;

    try {
      const response = await fetch(`${API_URL}?action=update_room&id=${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: room.name,
          capacity: room.capacity,
          type: room.type,
          active: 0,
        }),
      });

      const result = await response.json();

      if (response.ok) {
        alert("Salle désactivée avec succès");
        loadRooms();
      } else {
        alert("Erreur: " + result.error);
      }
    } catch (error) {
      console.error("Erreur:", error);
      alert("Erreur lors de la désactivation de la salle");
    }
  }
}

// GESTION DES SÉANCES

async function loadScreenings() {
  try {
    const response = await fetch(`${API_URL}?action=list_screenings`);
    screeningsData = await response.json();
    displayScreenings(screeningsData);
  } catch (error) {
    console.error("Erreur lors du chargement des séances:", error);
    showError("screeningsList", "Erreur lors du chargement des séances");
  }
}

function displayScreenings(screenings) {
  const container = document.getElementById("screeningsList");

  const activeScreenings = screenings.filter((screening) => {
    const room = roomsData.find((r) => r.id == screening.room_id);
    return room && room.active == 1;
  });

  if (activeScreenings.length === 0) {
    container.innerHTML = '<p class="loading">Aucune séance trouvée</p>';
    return;
  }

  container.innerHTML = activeScreenings
    .map((screening) => {
      const movie = allMoviesData.find((m) => m.id == screening.movie_id);
      const room = roomsData.find((r) => r.id == screening.room_id);

      return `
            <div class="item-card">
                <h3>${movie ? movie.title : "Film inconnu"}</h3>
                <p><strong>Salle:</strong> ${room ? room.name : "Salle inconnue"}</p>
                <p><strong>Date et heure:</strong> ${formatDateTime(screening.start_time)}</p>
                ${movie ? `<p><strong>Durée:</strong> ${movie.duration} minutes</p>` : ""}
                <div class="actions">
                    <button class="btn-edit" onclick="editScreening(${screening.id})">Modifier</button>
                    <button class="btn-delete" onclick="deleteScreening(${screening.id})">Supprimer</button>
                </div>
            </div>
        `;
    })
    .join("");
}

function showAddScreeningForm() {
  document.getElementById("screeningFormTitle").textContent =
    "Ajouter une séance";
  document.getElementById("screeningFormElement").reset();
  document.getElementById("screeningId").value = "";
  document.getElementById("screeningForm").style.display = "block";
  updateMovieSelects();
  updateRoomSelects();
}

function cancelScreeningForm() {
  document.getElementById("screeningForm").style.display = "none";
  document.getElementById("screeningFormElement").reset();
}

function editScreening(id) {
  const screening = screeningsData.find((s) => s.id == id);
  if (!screening) return;

  document.getElementById("screeningFormTitle").textContent =
    "Modifier la séance";
  document.getElementById("screeningId").value = screening.id;
  document.getElementById("screeningMovie").value = screening.movie_id;
  document.getElementById("screeningRoom").value = screening.room_id;

  const dateTime = screening.start_time.replace(" ", "T").slice(0, 16);
  document.getElementById("screeningTime").value = dateTime;

  document.getElementById("screeningForm").style.display = "block";
  updateMovieSelects();
  updateRoomSelects();
}

function updateMovieSelects() {
  const select = document.getElementById("screeningMovie");
  select.innerHTML =
    '<option value="">Sélectionner un film</option>' +
    allMoviesData
      .map((movie) => `<option value="${movie.id}">${movie.title}</option>`)
      .join("");
}

function updateRoomSelects() {
  const select = document.getElementById("screeningRoom");
  select.innerHTML =
    '<option value="">Sélectionner une salle</option>' +
    roomsData
      .filter((room) => room.active == 1)
      .map((room) => `<option value="${room.id}">${room.name}</option>`)
      .join("");
}

document
  .getElementById("screeningFormElement")
  .addEventListener("submit", async (e) => {
    e.preventDefault();

    const id = document.getElementById("screeningId").value;
    const data = {
      movie_id: parseInt(document.getElementById("screeningMovie").value),
      room_id: parseInt(document.getElementById("screeningRoom").value),
      start_time:
        document.getElementById("screeningTime").value.replace("T", " ") +
        ":00",
    };

    try {
      let response;
      if (id) {
        response = await fetch(`${API_URL}?action=update_screening&id=${id}`, {
          method: "PUT",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });
      } else {
        response = await fetch(`${API_URL}?action=create_screening`, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });
      }

      const result = await response.json();

      if (response.ok) {
        alert(result.message);
        cancelScreeningForm();
        loadScreenings();
      } else {
        alert("Erreur: " + result.error);
      }
    } catch (error) {
      console.error("Erreur:", error);
      alert("Erreur lors de l'enregistrement de la séance");
    }
  });

async function deleteScreening(id) {
  if (!confirm("Êtes-vous sûr de vouloir supprimer cette séance ?")) return;

  try {
    const response = await fetch(
      `${API_URL}?action=delete_screening&id=${id}`,
      {
        method: "DELETE",
      },
    );

    const result = await response.json();

    if (response.ok) {
      alert(result.message);
      loadScreenings();
    } else {
      alert("Erreur: " + result.error);
    }
  } catch (error) {
    console.error("Erreur:", error);
    alert("Erreur lors de la suppression de la séance");
  }
}

// FONCTIONS UTILITAIRES

function formatDateTime(dateTimeString) {
  const date = new Date(dateTimeString);
  return date.toLocaleString("fr-FR", {
    year: "numeric",
    month: "2-digit",
    day: "2-digit",
    hour: "2-digit",
    minute: "2-digit",
  });
}

function showError(containerId, message) {
  const container = document.getElementById(containerId);
  container.innerHTML = `<div class="error-message">${message}</div>`;
}
