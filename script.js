/*
    Cria e mostra um Bootstrap Modal
*/
function showModal({title, body, buttons = []}) {
    const modal = document.createElement("div");
    modal.className = "modal fade";
    modal.tabIndex = -1;
    modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">${title}</h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    ${body}
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    `;

    const footer = modal.querySelector(".modal-footer");
    buttons.forEach(button => {
        const btn = document.createElement("button");
        btn.type = button.type ?? "button";
        btn.className = button.className;
        btn.textContent = button.text;

        if (button.dismiss) {
            btn.setAttribute("data-bs-dismiss", "modal");
        }
        if (button.onClick) {
            btn.addEventListener("click", button.onClick);
        }

        footer.appendChild(btn);
    });

    document.body.appendChild(modal);

    const bsModal = new bootstrap.Modal(modal);

    modal.addEventListener("hidden.bs.modal", () => {
        bsModal.dispose();
        modal.remove();
    });

    bsModal.show();
    return modal;
}

/*
    Ao evento "click" nos botões, abre o Modal respectivo
*/
document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".create-user").forEach(button => {
        button.addEventListener("click", () => {
            showCreateUserModal();
        });
    });

    document.querySelectorAll(".edit-user").forEach(button => {
        button.addEventListener("click", () => {
            showEditUserModal(
                button.dataset.id,
                button.dataset.username
            );
        });
    });

    document.querySelectorAll(".promote-user").forEach(button => {
        button.addEventListener("click", () => {
            showPromoteUserModal(
                button.dataset.id,
                button.dataset.username
            );
        });
    });

    document.querySelectorAll(".unpromote-admin").forEach(button => {
        button.addEventListener("click", () => {
            showUnpromoteUserModal(
                button.dataset.id,
                button.dataset.username
            );
        });
    });

    document.querySelectorAll(".delete-user").forEach(button => {
        button.addEventListener("click", () => {
            showDeleteUserModal(
                button.dataset.id,
                button.dataset.username
            );
        });
    });

    document.querySelectorAll(".sql-script").forEach(button => {
        button.addEventListener("click", () => {
            showSqlModal(
                button.dataset.script,
                button.dataset.title,
                button.dataset.message
            );
        });
    });

    document.querySelectorAll(".remove").forEach(button => {
        button.addEventListener("click", () => {
            showRemoveModal(
                button.dataset.id,
                button.dataset.movie
            );
        });
    });
});

/*
    Função para mostrar Modal -> Create Button
*/
function showCreateUserModal() {

    const modal = showModal({
        title: "Criar Utilizador",
        body: `
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="alert alert-danger d-none"></div>
            </form>
        `,
        buttons: [
            {
                text: "Cancelar",
                className: "btn btn-secondary",
                dismiss: true
            },
            {
                text: "Criar Utilizador",
                className: "btn btn-primary",
                onClick: async () => {

                    const form = modal.querySelector("form");
                    const errorBox = modal.querySelector(".alert");
                    const formData = new FormData(form);

                    try {
                        const res = await fetch("admin/create_user.php", {
                            method: "POST",
                            body: formData
                        });
                        const data = await res.json();

                        if (!data.success) {
                            errorBox.textContent = data.message;
                            errorBox.classList.remove("d-none");
                            return;
                        }

                        bootstrap.Modal.getInstance(modal).hide();
                        location.reload();
                    } catch (e) {
                        errorBox.textContent = "! ERRO ! Tente outra vez.";
                        errorBox.classList.remove("d-none");
                    }
                }
            }
        ]
    });
}

/*
    Função para mostrar Modal -> Edit Button
*/
function showEditUserModal(id, username) {

    const modal = showModal({
        title: "Editar Utilizador",
        body: `
            <form method="POST">
                <input type="hidden" name="id" value="${id}">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        name="username"
                        value="${username}"
                        required>
                </div>
                <div class="alert alert-danger d-none"></div>
            </form>
        `,
        buttons: [
            {
                text: "Cancelar",
                className: "btn btn-secondary",
                dismiss: true
            },
            {
                text: "Guardar Alterações",
                className: "btn btn-primary",
                onClick: async () => {

                    const form = modal.querySelector("form");
                    const errorBox = modal.querySelector(".alert");
                    const formData = new FormData(form);

                    try {
                        const res = await fetch("admin/edit_user.php", {
                            method: "POST",
                            body: formData
                        });
                        const data = await res.json();

                        if (!data.success) {
                            errorBox.textContent = data.message;
                            errorBox.classList.remove("d-none");
                            return;
                        }

                        bootstrap.Modal.getInstance(modal).hide();
                        location.reload();
                    } catch (e) {
                        errorBox.textContent = "! ERRO ! Tente outra vez.";
                        errorBox.classList.remove("d-none");
                    }
                }
            }
        ]
    });
}

/*
    Função para mostrar Modal -> Promote Button
*/
function showPromoteUserModal(id, username) {

    const modal = showModal({
        title: "Promover Utilizador",
        body: `
            <form method="POST">
                <input type="hidden" name="id" value="${id}">
                <p>Promover username:<strong>${username}</strong> a <span class="text-warning">administrador</span>?</p>
                <div class="alert alert-danger d-none"></div>
            </form>
        `,
        buttons: [
            {
                text: "Cancelar",
                className: "btn btn-secondary",
                dismiss: true
            },
            {
                text: "Promover",
                className: "btn btn-warning text-white",
                onClick: async () => {

                    const form = modal.querySelector("form");
                    const errorBox = modal.querySelector(".alert");
                    const formData = new FormData(form);

                    try {
                        const res = await fetch("admin/promote_user.php", {
                            method: "POST",
                            body: formData
                        });
                        const data = await res.json();

                        if (!data.success) {
                            errorBox.textContent = data.message;
                            errorBox.classList.remove("d-none");
                            return;
                        }

                        bootstrap.Modal.getInstance(modal).hide();
                        location.reload();
                    } catch (e) {
                        errorBox.textContent = "! ERRO ! Tente outra vez.";
                        errorBox.classList.remove("d-none");
                    }
                }
            }
        ]
    });
}

/*
    Função para mostrar Modal -> Unpromote Button
*/
function showUnpromoteUserModal(id, username) {

    const modal = showModal({
        title: "Despromover Utilizador",
        body: `
            <form method="POST">
                <input type="hidden" name="id" value="${id}">
                <p>Despromover username:<strong>${username}</strong> para <i>user</i>?</p>
                <div class="alert alert-danger d-none"></div>
            </form>
        `,
        buttons: [
            {
                text: "Cancelar",
                className: "btn btn-secondary",
                dismiss: true
            },
            {
                text: "Despromover",
                className: "btn btn-warning text-white",
                onClick: async () => {

                    const form = modal.querySelector("form");
                    const errorBox = modal.querySelector(".alert");
                    const formData = new FormData(form);

                    try {
                        const res = await fetch("admin/unpromote_admin.php", {
                            method: "POST",
                            body: formData
                        });
                        const data = await res.json();

                        if (!data.success) {
                            errorBox.textContent = data.message;
                            errorBox.classList.remove("d-none");
                            return;
                        }

                        bootstrap.Modal.getInstance(modal).hide();
                        location.reload();
                    } catch (e) {
                        errorBox.textContent = "! ERRO ! Tente outra vez.";
                        errorBox.classList.remove("d-none");
                    }
                }
            }
        ]
    });
}

/*
    Função para mostrar Modal -> Delete Button
*/
function showDeleteUserModal(id, username) {

    const modal = showModal({
        title: "Eliminar Utilizador",
        body: `
            <form method="POST">
                <input type="hidden" name="id" value="${id}">
                <p>Tem a certeza que quer <span class="text-danger">eliminar</span> username:<strong>${username}</strong>?</p>
                <div class="alert alert-danger d-none"></div>
            </form>
        `,
        buttons: [
            {
                text: "Cancelar",
                className: "btn btn-secondary",
                dismiss: true
            },
            {
                text: "ELIMINAR",
                className: "btn btn-danger",
                onClick: async () => {

                    const form = modal.querySelector("form");
                    const errorBox = modal.querySelector(".alert");
                    const formData = new FormData(form);

                    try {
                        const res = await fetch("admin/delete_user.php", {
                            method: "POST",
                            body: formData
                        });
                        const data = await res.json();

                        if (!data.success) {
                            errorBox.textContent = data.message;
                            errorBox.classList.remove("d-none");
                            return;
                        }

                        bootstrap.Modal.getInstance(modal).hide();
                        location.reload();
                    } catch (e) {
                        errorBox.textContent = "! ERRO ! Tente outra vez.";
                        errorBox.classList.remove("d-none");
                    }
                }
            }
        ]
    });
}

/*
    Função para mostrar Modal -> SQL
*/
async function showSqlModal(script, title, message) {

    const response = await fetch(`admin/get_sql.php?script=${encodeURIComponent(script)}`);

    const sql = await response.text();

    const modal = showModal({
        title: title,
        body: `
            <form method="POST">
                <input type="hidden" name="script" value="${script}">

                <pre class="bg-light border rounded p-3" style="max-height:300px;overflow:auto;">${sql}</pre>

                <p class="mt-3">${message}</p>

                <div class="alert alert-danger d-none"></div>
            </form>
        `,
        buttons: [
            {
                text: "Cancelar",
                className: "btn btn-secondary",
                dismiss: true
            },
            {
                text: "Executar",
                className: "btn btn-primary",
                onClick: async () => {

                    const form = modal.querySelector("form");
                    const errorBox = modal.querySelector(".alert");
                    const formData = new FormData(form);

                    try {
                        const res = await fetch("admin/execute_sql.php", {
                            method: "POST",
                            body: formData
                        });
                        const data = await res.json();

                        if (!data.success) {
                            errorBox.textContent = data.message;
                            errorBox.classList.remove("d-none");
                            return;
                        }

                        bootstrap.Modal.getInstance(modal).hide();
                        location.reload();
                    } catch (e) {
                        errorBox.textContent = "! ERRO ! Tente outra vez.";
                        errorBox.classList.remove("d-none");
                    }
                }
            }
        ]
    });
}

/*
    Função para mostrar Modal -> Remove Button
*/
function showRemoveModal(id, movie) {

    const modal = showModal({
        title: "Remover filme",
        body: `
            <form method="POST">
                <input type="hidden" name="id" value="${id}">
                <p>Tem a certeza que quer <span class="text-danger">remover</span> o filme <strong>${movie}</strong> da sua coleção?</p>
                <div class="alert alert-danger d-none"></div>
            </form>
        `,
        buttons: [
            {
                text: "Cancelar",
                className: "btn btn-secondary",
                dismiss: true
            },
            {
                text: "REMOVER",
                className: "btn btn-danger",
                onClick: async () => {

                    const form = modal.querySelector("form");
                    const errorBox = modal.querySelector(".alert");
                    const formData = new FormData(form);

                    try {
                        const res = await fetch("remove_from_collection.php", {
                            method: "POST",
                            body: formData
                        });
                        const data = await res.json();

                        if (!data.success) {
                            errorBox.textContent = data.message;
                            errorBox.classList.remove("d-none");
                            return;
                        }

                        bootstrap.Modal.getInstance(modal).hide();
                        location.reload();
                    } catch (e) {
                        errorBox.textContent = "! ERRO ! Tente outra vez.";
                        errorBox.classList.remove("d-none");
                    }
                }
            }
        ]
    });
}