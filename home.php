
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f5f9;
            margin: 0;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }
        #app {
            width: 100%;
            max-width: 380px;
            background-color: white;
            border: 1px solid #dcdcdc;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            
        }
        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            background-color: #6c9ed8;
            color: white;
            margin-top: 10px;
            margin-left: 35px;
        }
        </style>
</head>
<body>

<div id="app">

    <h2>HOME</h2>

    <p v-if="pesan" :style="{ color: warnaPesan }">
        {{ pesan }}
    </p>

    <div v-if="email">

        <label>Email:</label><br>
        <input type="email" v-model="email" required>
        <br><br>

        <label>Password:</label><br>
        <input
            type="password"
            v-model="password"
            placeholder="Kosongkan jika tidak ingin mengubah password"
        >
        <br><br>

        <button @click="ubah">UBAH</button>

        <button @click="logout">LOGOUT</button>

    </div>

</div>

<script>
const { createApp } = Vue;

createApp({

    data() {
        return {
            email: "",
            password: "",
            pesan: "",
            warnaPesan: "green"
        }
    },

    mounted() {
        this.cekSession();
    },

    methods: {

        async cekSession() {

            const response = await fetch("backend/check_session.php");
            const hasil = await response.json();

            if (hasil.status === "success") {
                this.email = hasil.email;
            } else {
                window.location.href = "index.php";
            }

        },

        async ubah() {

            const response = await fetch("backend/update.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    email: this.email,
                    password: this.password
                })
            });

            const hasil = await response.json();

            this.pesan = hasil.pesan;

            if (hasil.status === "success") {
                this.warnaPesan = "green";
                this.password = "";
            } else {
                this.warnaPesan = "red";
            }

        },

        async logout() {

            const response = await fetch("backend/logout.php", {
                method: "POST"
            });

            const hasil = await response.json();

            if (hasil.status === "success") {
                window.location.href = "index.php";
            }

        }

    }

}).mount("#app");
</script>

</body>
</html>
