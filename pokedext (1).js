const fetchPokemon = () => {

    const pokeNameInput = document.getElementById("pokeNameInput");

    let pokeName = pokeNameInput.value.toLowerCase();

    const url = `https://pokeapi.co/api/v2/pokemon/${pokeName}`;

    fetch(url)
        .then((res) => {

            if (res.status != 200) {

                console.log(res);

                pokeImage("./pokemon.gif");

            } else {

                return res.json();

            }

        })

        .then((data) => {

            if (data) {

                console.log(data);

                let pokeImg = data.sprites.front_default;

                pokeImage(pokeImg);

                document.getElementById("pokeName").innerHTML =
                    `Nombre: ${data.forms[0].name}`;

                document.getElementById("pokeHe").innerHTML =
                    `Altura: ${data.height}`;

                document.getElementById("pokeWe").innerHTML =
                    `Peso: ${data.weight}`;

                document.getElementById("pokeType").innerHTML =
                    `Tipo: ${data.types[0].type.name}`;

                document.getElementById("pokeitem").innerHTML =
                    `Habilidad: ${data.abilities[0].ability.name}`;

                document.getElementById("pokemove1").innerHTML =
                    `Movimiento 1: ${data.moves[0].move.name}`;

                document.getElementById("pokemove2").innerHTML =
                    `Movimiento 2: ${data.moves[1].move.name}`;

                document.getElementById("pokemove3").innerHTML =
                    `Movimiento 3: ${data.moves[2].move.name}`;

                document.getElementById("pokemove4").innerHTML =
                    `Movimiento 4: ${data.moves[3].move.name}`;

                document.getElementById("pokeid").innerHTML =
                    `ID: ${data.id}`;

                document.getElementById("pokeorder").innerHTML =
                    `Orden: ${data.order}`;

                const miCanvas =
                    document.getElementById("miCanvas").getContext("2d");

                if (window.miCanva != undefined)
                    window.miCanva.destroy();

                window.miCanva = new Chart(miCanvas, {

                    type: "bar",

                    data: {

                        labels: [
                            "HP",
                            "Attack",
                            "Defense",
                            "Special-A",
                            "Special-D",
                            "Speed"
                        ],

                        datasets: [{

                            label: data.forms[0].name,

                            data: [
                                data.stats[0].base_stat,
                                data.stats[1].base_stat,
                                data.stats[2].base_stat,
                                data.stats[3].base_stat,
                                data.stats[4].base_stat,
                                data.stats[5].base_stat
                            ],

                            backgroundColor: [
                                "#ffcb05",
                                "#ffcb05",
                                "#ffcb05",
                                "#ffcb05",
                                "#ffcb05",
                                "#ffcb05"
                            ],

                            borderWidth: 1

                        }]
                    }
                });
            }
        });
}

const pokeImage = (url) => {

    const pokePhoto = document.getElementById("pokeImg");

    pokePhoto.src = url;
}