/*
 * SweearAlert2
 * Swal com classes do tailwind.css
 */

const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 1500,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  },
});

const AlertSwal = Swal.mixin({
  customClass: {
    confirmButton: "btn-hover bg-sky-500 hover:bg-sky-400/100 text-white font-semibold py-2 px-3 rounded-lg mx-1",
    cancelButton: "btn-hover bg-red-500 hover:bg-red-400/100 text-white font-semibold py-2 px-3 rounded-lg",
  },
  buttonsStyling: false,
  showCloseButton: true,

  cancelButtonText: "Cancelar",
  confirmButtonText: "Confirmar",
});

const AlertSwalInput = Swal.mixin({
  input: "password",
  inputAttributes: {
    autocapitalize: "off",
    required: true,
  },
  customClass: {
    confirmButton: "btn-hover bg-[#256520] hover:bg-emerald-700 text-white font-semibold py-2 px-3 rounded-lg mx-1",
    cancelButton: "btn-hover bg-red-600 hover:bg-red-500 text-white font-semibold py-2 px-3 rounded-lg",
  },
  buttonsStyling: false,
  showCloseButton: true,

  cancelButtonText: "Cancelar",
  confirmButtonText: "Confirmar",
});

function sendNotification(subject, icon, text) {
  if (Notification.permission == "granted") {
    new Notification("Plataforma NetMoney: " + subject, {
      icon: icon,
      body: text,
    });
  } else {
    Notification.requestPermission().then((permission) => {
      if (permission == "granted" || permission == "default") {
        new Notification("Plataforma NetMoney: " + subject, {
          icon: icon,
          body: text,
        });
      }
    });
  }
}

function verificarPassword(password = "") {
  if (password != "" || password != undefined) {
    if (password.length >= 6) {
      if (/[a-zA-Z]/.test(password) && /[0-9]/.test(password)) {
        return true;
      }
    }
  }

  return false;
}

$(document.body).ready(function () {
  if (
    Notification.permission == "denied" ||
    Notification.permission == "default"
  ) {
    Notification.requestPermission().then((permission) => {
      if (permission == "granted") {
        new Notification("Plataforma recrutamento: Novas notificações serão enviadas", {
          body: "Obrigado por concordar com o envio de notificações",
        });
      }
    });
  }
});
