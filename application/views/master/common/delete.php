<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<style>
    .toasts-container {
        position: fixed;
        top: 2rem;
        right: 1rem;
        padding-left: 1rem;
        z-index: 999999;
        width: min(375px, 95%);
    }

    .toast-notification {
        position: relative;
        width: 100%;
        margin-bottom: .75rem;
        background: #f8f8ff;
        border-radius: 2px;
        box-shadow: 1px 7px 14px -5px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .hide-toast {
        display: none;
    }

    .toast-notification .toast-content {
        font-weight: 400;
        color: #353b48;
        padding: 1rem;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 0 1rem;
    }

    .toast-notification .toast-icon {
        background-color: #27ae60;
        color: #fff;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .toast-notification .toast-icon i {
        font-size: 1.25rem;
    }

    .toast-notification .toast-progress {
        height: 2px;
        width: 100%;
        position: absolute;
        bottom: 0;
    }

    .toast-notification .toast-progress-bar {
        background-color: #b7b7b7;
        height: 2px;
        animation: toastProgress 3s ease-in-out forwards;
    }

    .slide-in-slide-out {
        animation: slideInRight 0.3s ease-in-out forwards, slideOutRight 0.5s ease-in-out forwards 3s;
        transform: translateX(110%);
    }

    .slide-in-fade-out {
        animation: slideInRight 0.3s ease-in-out forwards, fadeOut 0.5s ease-in-out forwards 3s;
        transform: translateX(110%);
    }

    .fade-in-fade-out {
        animation: fadeIn 0.3s ease-in-out forwards, fadeOut 0.5s ease-in-out forwards 3s;
        opacity: 0;
    }

    .wiggle-me {
        animation: wiggle 2s ease-in;
    }

    @keyframes slideInRight {
        0% {
            transform: translateX(110%);
        }

        75% {
            transform: translateX(-10%);
        }

        100% {
            transform: translateX(0%);
        }
    }

    @keyframes slideOutRight {
        0% {
            transform: translateX(0%);
        }

        25% {
            transform: translateX(-10%);
        }

        100% {
            transform: translateX(110%);
        }
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @keyframes fadeOut {
        0% {
            opacity: 1;
        }

        100% {
            opacity: 0;
        }
    }

    @keyframes toastProgress {
        0% {
            width: 100%;
        }

        100% {
            width: 0%;
        }
    }

    @keyframes wiggle {

        0%,
        7% {
            transform: rotateZ(0);
        }

        15% {
            transform: rotateZ(-13deg);
        }

        20% {
            transform: rotateZ(9deg);
        }

        25% {
            transform: rotateZ(-10deg);
        }

        30% {
            transform: rotateZ(7deg);
        }

        35% {
            transform: rotateZ(-2deg);
        }

        40%,
        100% {
            transform: rotateZ(0);
        }
    }

    @media screen and (max-width: 600px) {
        .toast-msg {
            font-size: 0.8rem;
        }
    }
</style>

<div class="toasts-container"></div>

<script>
    const toastsContainer = $(".toasts-container");
            let toastCounter = 1;
        
            const ALERT_ICONS_CONFIG = {
                success: { 
                    icon: 'fa-check',
                    iconColor: '#27ae60'
                },
                danger: { 
                    icon: 'fa-xmark',
                    iconColor: '#c0392b'
                },
                info: { 
                    icon: 'fa-info',
                    iconColor: '#2980b9'
                },
                warning: { 
                    icon: 'fa-triangle-exclamation',
                    iconColor: '#f39c12'
                }
            }
        
            function displayToastNotification(msg, icon, iconColor, animation = 'fade-in-fade-out') {
                const className = 'toast-' + toastCounter;
        
                const newNode = `
                        <div class="${className} toast-notification ${animation}">
                            <div class="toast-content">
                                <div class="toast-icon wiggle-me" style="background-color: ${iconColor}">
                                <i class="fa-solid ${icon}"></i>
                                </div>
                                <div class="toast-msg">${msg}</div>
                            </div>
                            <div class="toast-progress">
                                <div class="toast-progress-bar"></div>
                            </div>
                        </div>
                    `;
        
                toastsContainer.append(newNode);
        
                setTimeout(function() {
                    $(`.${className}`).remove();
                }, 3800);
        
                toastCounter++;
            }
        
            function showAlert(type, msg) {
                const { icon, iconColor } = ALERT_ICONS_CONFIG[type];
                displayToastNotification(msg, icon, iconColor);
            }

    function blockStatus(e, tableName, idColName, statusColName) {
        e.preventDefault();
        if(confirm("Are you sure? Wan't to block this??")) {
            const id = e.target.dataset.id;
            const formData = new FormData();
            formData.append('id', id);
            formData.append('tableName', tableName);
            formData.append('idColName', idColName);
            formData.append('statusColName', statusColName);

            $.ajax({
                method: 'POST',
                contentType: false,
                url: '<?= base_url(); ?>master/block_status/',
                processData: false,
                data: formData,
                success: (res) => {
                    if(res === 'success') {
                        showAlert('success', 'Successfully blocked!');
                        setTimeout(() => { location.reload(); }, 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    }

    function unBlockStatus(e, tableName, idColName, statusColName) {
        e.preventDefault();

        if(confirm("Are you sure? Wan't to Un-Block this??")) {
            const id = e.target.dataset.id;
            const formData = new FormData();
            formData.append('id', id);
            formData.append('tableName', tableName);
            formData.append('idColName', idColName);
            formData.append('statusColName', statusColName);

            $.ajax({
                method: 'POST',
                contentType: false,
                url: '<?= base_url(); ?>master/un_block_status/',
                processData: false,
                data: formData,
                success: (res) => {
                    if(res === 'success') {
                        showAlert('success', 'Successfully Un-blocked!');
                        setTimeout(() => { location.reload(); }, 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    }

    function handlePermanentDeletion(e, tableName, idColName) {
        e.preventDefault();

        if(confirm('Are you sure? Wan\'t to delete this permanently??')) {
            const id = e.target.dataset.id;
            const formData = new FormData();
            formData.append('id', id);
            formData.append('tableName', tableName);
            formData.append('idColName', idColName);

            $.ajax({
                method: 'POST',
                contentType: false,
                url: '<?= base_url(); ?>master/permanent_deletion/',
                processData: false,
                data: formData,
                success: (res) => {
                    if(res === 'success') {
                        showAlert('success', 'Successfully deleted!');
                        setTimeout(() => { location.reload(); }, 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    }
</script>