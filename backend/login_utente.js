Authorization: Bearer <jwt>

//Chiamata login (fetch)

function login(username, password) {
    fetch('http://localhost:8000/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
            username,
            password
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.access_token) {
            localStorage.setItem('token', data.access_token);
            alert("Login riuscito!");
        } else {
            alert("Errore di login");
        }
    });
}

//Accesso a endpoint protetto

function getProfile() {
    const token = localStorage.getItem('token');
    fetch('http://localhost:8000/me', {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`
        }
    })
    .then(res => res.json())
    .then(data => {
        console.log('Utente loggato:', data);
    });
}
