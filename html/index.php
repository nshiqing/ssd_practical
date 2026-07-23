<!DOCTYPE html>
<html>
<head>
    <title>Search</title>

    <script>
    function validateForm() {

        let input = document.getElementById("search").value.trim();

        const min = 3;
        const max = 30;

        if (input.length < min || input.length > max) {
            alert("Search term must be between 3 and 30 characters.");
            return false;
        }

        // Allow only letters, numbers and spaces
        const regex = /^[A-Za-z0-9 ]+$/;

        if (!regex.test(input)) {
            alert("Invalid characters detected.");
            document.getElementById("search").value = "";
            return false;
        }

        return true;
    }
    </script>

</head>

<body>

<h2>Simple Search</h2>

<form action="search.php" method="POST" onsubmit="return validateForm();">

    <input
        type="text"
        id="search"
        name="search"
        required
        minlength="3"
        maxlength="30">

    <br><br>

    <button type="submit">
        Search
    </button>

</form>

</body>
</html>
