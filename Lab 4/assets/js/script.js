document.addEventListener('DOMContentLoaded', function() {
	const toggleBtn = document.getElementById('toggle-btn');
	const usernameField = document.getElementById('username-field');
	const confirmField = document.getElementById('confirm-field');
	const formTitle = document.getElementById('form-title');
	const submitBtn = document.getElementById('submit-btn');

	const container = document.querySelector('.container');

	toggleBtn.addEventListener('click', function() {
		const isHidden = usernameField.style.display === 'none' || usernameField.style.display === '';
		if (isHidden) {
			usernameField.style.display = 'block';
			confirmField.style.display = 'block';
			formTitle.innerText = 'Register';
			submitBtn.innerText = 'Register';
			toggleBtn.innerText = 'Back to Login';
			container.classList.add('register-mode');
			toggleBtn.setAttribute('aria-pressed', 'true');
		} else {
			usernameField.style.display = 'none';
			confirmField.style.display = 'none';
			formTitle.innerText = 'Login';
			submitBtn.innerText = 'Login';
			toggleBtn.innerText = 'Register';
			container.classList.remove('register-mode');
			toggleBtn.setAttribute('aria-pressed', 'false');
		}
	});

	const authForm = document.getElementById('auth-form');
	
	// Update form action when toggling between login/register
	function updateFormAction() {
		const mode = formTitle.innerText === 'Login' ? 'login' : 'register';
		authForm.action = mode === 'login' ? 'login.php' : 'register.php';
	}
	
	// Call it initially to set the default action
	updateFormAction();
	
	// Update the toggle click handler to also update form action
	const originalToggleHandler = toggleBtn.onclick;
	toggleBtn.addEventListener('click', function() {
		updateFormAction();
	});

	// Display server response message if available
	if (typeof serverResponse !== 'undefined' && serverResponse.message) {
		showMessage(serverResponse.message, serverResponse.status === 'success');
	}

	authForm.addEventListener('submit', function(event) {
		event.preventDefault(); // Always prevent default to use AJAX
		clearMessage();

		const mode = formTitle.innerText === 'Login' ? 'login' : 'register';
		const email = document.getElementById('email').value.trim();
		const password = document.getElementById('password').value;
		const username = document.getElementById('username').value.trim();
		const confirmPassword = document.getElementById('confirm-password').value;

		// Validation - prevent form submission if validation fails
		if (mode === 'register') {
			if (!username) {
				showMessage('Username is required');
				return false;
			}
		}

		if (!email) {
			showMessage('Email is required');
			return false;
		}
		
		if (!validateEmail(email)) {
			showMessage('Please enter a valid email address');
			return false;
		}
		
		if (!password) {
			showMessage('Password is required');
			return false;
		}
		
		if (mode === 'register' && password !== confirmPassword) {
			showMessage('Passwords do not match');
			return false;
		}

		// If validation passes, submit via AJAX
		const formData = new FormData(authForm);
		const actionUrl = mode === 'login' ? 'login.php' : 'register.php';

		fetch(actionUrl, {
			method: 'POST',
			body: formData
		})
		.then(response => response.json())
		.then(data => {
			if (data.status === 'success') {
				showMessage(data.message, true);
				// Redirect after a short delay
				setTimeout(() => {
					window.location.href = data.redirect;
				}, 500);
			} else {
				showMessage(data.message, false);
			}
		})
		.catch(error => {
			showMessage('An error occurred. Please try again.');
			console.error('Error:', error);
		});

		return false;
	});

	function validateEmail(email) {
		// simple RFC 5322-ish regex for client-side validation
		const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
		return re.test(email);
	}

	function showMessage(msg, success = false) {
		const el = document.getElementById('message');
		el.style.color = success ? '#0a0' : '#b00';
		el.innerText = msg;
	}

	function clearMessage() {
		const el = document.getElementById('message');
		el.innerText = '';
	}
});
