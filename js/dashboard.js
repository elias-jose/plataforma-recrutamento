
// Toggle sidebar
const toggleSidebar = document.getElementById('toggleSidebar');
const sidebar = document.querySelector('.sidebar');
const mainContent = document.getElementById('contentArea');
const mobileMenuBtn = document.getElementById('mobileMenuBtn'); 

toggleSidebar.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    if (sidebar.classList.contains('collapsed')) {
        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('active');
        } else {
            mainContent.style.marginLeft = '80px';
        }
    } else {
        mainContent.style.marginLeft = '256px';
    }
});

mobileMenuBtn.addEventListener('click', () => {
    sidebar.classList.toggle('active');
});


// Mobile responsive
function handleResize() {

    if (window.innerWidth <= 768) {
        sidebar.classList.remove('collapsed');
        mainContent.style.marginLeft = '0';
    } else {
        sidebar.classList.remove('active');
        if (sidebar.classList.contains('collapsed')) {
            mainContent.style.marginLeft = '80px';
        } else {
            mainContent.style.marginLeft = '256px';
        }
    }
}


function partilhar(rede, code) {
    const url = encodeURIComponent("http://localhost/Plataforma-NetMoney/pages/cadastro.php?u="+code); // link atual da página
    const texto = encodeURIComponent("Olha só esta plataforma incrível de investimento: "); 

    let link = "";

    switch (rede) {
        case "facebook":
            link = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case "whatsapp":
            link = `https://api.whatsapp.com/send?text=${texto}${url}`;
            break;
        case "telegram":
            link = `https://t.me/share/url?url=${url}&text=${texto}`;
            break;
        case "threads":
            link = `https://www.threads.net/intent/post?text=${texto}${url}`;
           break;
    }



    window.open(link, "_blank"); // abre a rede em nova aba
}

window.addEventListener('resize', handleResize);
handleResize();