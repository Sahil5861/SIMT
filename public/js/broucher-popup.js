function openBrochurePopup() {

    document.getElementById("brochurePopup").style.display = "block"
    document.body.style.overflow = "hidden";

    loadCaptcha()

}

function closeBrochurePopup() {

    document.getElementById("brochurePopup").style.display = "none"
    document.body.style.overflow = "auto";

}


function loadCaptcha() {

    fetch('/generate-captcha')

        .then(res => res.json())

        .then(data => {

            drawCaptcha(data.captcha)

        })

}

function toggleDownloadBtn(self) {

    let btn = document.querySelector('.download-btn');

    console.log(btn);

    if (self.checked) {
        btn.classList.remove('disabled');
        btn.disabled = false;
    } else {
        btn.classList.add('disabled');
        btn.disabled = true;
    }

}


function drawCaptcha(text) {

    let canvas = document.getElementById("captchaCanvas")

    let ctx = canvas.getContext("2d")

    ctx.clearRect(0, 0, canvas.width, canvas.height)

    ctx.fillStyle = "#f3f3f3"
    ctx.fillRect(0, 0, canvas.width, canvas.height)


    /* noise lines */

    for (let i = 0; i < 5; i++) {

        ctx.strokeStyle = randomColor()

        ctx.beginPath()

        ctx.moveTo(Math.random() * 180, Math.random() * 50)

        ctx.lineTo(Math.random() * 180, Math.random() * 50)

        ctx.stroke()

    }


    /* draw letters */

    for (let i = 0; i < text.length; i++) {

        let x = 20 + i * 25
        let y = 30

        let angle = (Math.random() * 30 - 15) * Math.PI / 180

        ctx.save()

        ctx.translate(x, y)
        ctx.rotate(angle)

        ctx.font = "24px Arial"
        ctx.fillStyle = randomColor()

        ctx.fillText(text[i], 0, 0)

        ctx.restore()

    }


    /* noise dots */

    for (let i = 0; i < 30; i++) {

        ctx.fillStyle = randomColor()

        ctx.beginPath()

        ctx.arc(Math.random() * 180, Math.random() * 50, 1, 0, Math.PI * 2)

        ctx.fill()

    }

}


function randomColor() {

    let letters = "0123456789ABCDEF"

    let color = "#"

    for (let i = 0; i < 6; i++) {

        color += letters[Math.floor(Math.random() * 16)]

    }

    return color

}


function refreshCaptcha() {

    loadCaptcha()

}



document.getElementById("brochureForm").addEventListener("submit", function (e) {

    e.preventDefault()

    let form = this
    let url = form.dataset.action

    let formData = new FormData(form)

    let msgBox = document.getElementById("brochureMessage")
    let btn = form.querySelector(".download-btn")

    btn.disabled = true
    btn.innerText = "Downloading..."

    fetch(url, {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })

        .then(res => res.json())

        .then(data => {

            msgBox.style.display = "block"

            if (data.status) {

                msgBox.className = "message-success"
                msgBox.innerText = data.message

                form.reset()

                btn.innerText="Download Brochure"
                btn.classList.add("disabled");


                if(data.download){

                    let link=document.createElement('a')
                    link.href=data.download
                    link.download="SIMT-Brochure.pdf"
                    document.body.appendChild(link)
                    link.click()
                    document.body.removeChild(link)

                }
            }
            else {

                msgBox.className = "message-error"
                msgBox.innerText = data.message

                btn.disabled=false
                btn.innerText="Download Brochure"

            }

            refreshCaptcha()

        })

        .catch(() => {

            msgBox.style.display = "block"
            msgBox.className = "message-error"
            msgBox.innerText = "Something went wrong"

            btn.disabled=false
            btn.innerText="Download Brochure"

        })

})



loadCaptcha()
