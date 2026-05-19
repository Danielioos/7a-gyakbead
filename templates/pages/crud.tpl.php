<link rel="stylesheet" href="<?= BASE_URL ?>/styles/crud.css">

<main>
    <h1>Gépek CRUD</h1>
    <div class="box">

        <div class="form">
            <input id="gyarto" placeholder="Gyártó">
            <input id="tipus" placeholder="Típus">
            <input id="kijelzo" placeholder="Kijelző(INCH)">
            <input id="memoria" placeholder="Memória(GB)">
            <input id="merevlemez" placeholder="HDD(GB)">
            <input id="ar" placeholder="Ár(FT)">
            <button class="mentes" onclick="save()">
                Mentés
            </button>

        </div>
        <div id="list"></div>
    </div>

</main>
<script>
    let editId = null;
    async function load() {
        const res = await fetch("logicals/crud.php?action=get");
        const data = await res.json();
        let html = `
        <div class="table-wrapper">
        <table>
            <tr>
                <th>Gyártó</th>
                <th>Típus</th>
                <th>Kijelző</th>
                <th>RAM</th>
                <th>HDD</th>
                <th>Ár</th>
                <th>Művelet</th>
            </tr>
        `;
        data.forEach(g => {
            html += `
            <tr>
                <td>${g.gyarto}</td>
                <td>${g.tipus}</td>
                <td>${g.kijelzo}</td>
                <td>${g.memoria}</td>
                <td>${g.merevlemez}</td>
                <td>${g.ar}</td>
                <td>
                    <button
                        class="edit"
                        onclick='edit(
                            ${g.id},
                            ${JSON.stringify(g.gyarto)},
                            ${JSON.stringify(g.tipus)},
                            ${JSON.stringify(g.kijelzo)},
                            ${g.memoria},
                            ${g.merevlemez},
                            ${g.ar}
                        )'
                    >
                        Edit
                    </button>
                    <button
                        class="delete"
                        onclick="del(${g.id})"
                    >
                        Delete
                    </button>
                </td>
            </tr>
            `;
        });
        html += `
        </table>
        </div>
        `;
        document.getElementById("list").innerHTML = html;
    }

    function edit(id, gyarto, tipus, kijelzo, memoria, merevlemez, ar) {
        editId = id;
        document.getElementById("gyarto").value = gyarto;
        document.getElementById("tipus").value = tipus;
        document.getElementById("kijelzo").value = kijelzo;
        document.getElementById("memoria").value = memoria;
        document.getElementById("merevlemez").value = merevlemez;
        document.getElementById("ar").value = ar;
    }

    async function save() {

        let data = {
            id: editId,
            gyarto: document.getElementById("gyarto").value,
            tipus: document.getElementById("tipus").value,
            kijelzo: document.getElementById("kijelzo").value,
            memoria: document.getElementById("memoria").value,
            merevlemez: document.getElementById("merevlemez").value,
            ar: document.getElementById("ar").value
        };
        let url;
        if (editId) {
            url = "logicals/crud.php?action=update";
        } else {
            url = "logicals/crud.php?action=add";
        }
        await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        });
        editId = null;
        document.querySelectorAll("input").forEach(i => {
            i.value = "";
        });
        load();
    }

    function del(id) {

        if (!confirm("Biztos törlöd?")) {
            return;
        }
        fetch("logicals/crud.php?action=delete&id=" + id)
            .then(() => {
                load();
            });
    }

    load();
</script>