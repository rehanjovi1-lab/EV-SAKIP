$(document).ready(function() {
    // Load notifications
    function loadNotifications() {
        $.get(site_url + 'notification/get_notifications', function(data) {
            try {
                const notifications = JSON.parse(data);
                const $list = $('#notification-list');
                $list.empty();
                
                if (notifications.length === 0) {
                    $list.append('<a href="#" class="dropdown-item"><i class="fas fa-envelope mr-2"></i> Tidak ada notifikasi baru</a>');
                } else {
                    notifications.forEach(function(notif) {
                        const timeAgo = moment(notif.created_at).fromNow();
                        const unreadClass = notif.is_read ? '' : 'font-weight-bold';
                        $list.append(`
                            <a href="${notif.related_url || '#'}" class="dropdown-item ${unreadClass} mark-as-read" data-id="${notif.id}">
                                <div class="media">
                                    <div class="media-body">
                                        <h3 class="dropdown-item-title">${notif.title}</h3>
                                        <p class="text-sm">${notif.message}</p>
                                        <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> ${timeAgo}</p>
                                    </div>
                                </div>
                            </a>
                        `);
                    });
                }
            } catch (e) {
                console.error('Error loading notifications:', e);
            }
        }).fail(function(xhr, status, error) {
            console.error('Failed to load notifications:', status, error);
        });
    }

    // Update notification count
    function updateNotificationCount() {
        $.get(site_url + 'notification/get_unread_count', function(data) {
            try {
                const result = JSON.parse(data);
                const count = parseInt(result.count);
                const $badge = $('#notification-badge');
                const $header = $('#notification-header');
                
                $badge.text(count);
                $header.text(count + ' Notifikasi');
                
                // Update page title if there are unread notifications
                document.title = count > 0 
                    ? `(${count}) ${document.title.replace(/^\(\d+\)\s*/, '')}` 
                    : document.title.replace(/^\(\d+\)\s*/, '');
            } catch (e) {
                console.error('Error updating notification count:', e);
            }
        }).fail(function(xhr, status, error) {
            console.error('Failed to update notification count:', status, error);
        });
    }

    // Mark as read when clicked
    $(document).on('click', '.mark-as-read', function(e) {
        e.preventDefault();
        const $this = $(this);
        const notificationId = $this.data('id');
        const redirectUrl = $this.attr('href');
        
        if (notificationId) {
            $.post(site_url + 'notification/mark_as_read/' + notificationId, function() {
                $this.removeClass('font-weight-bold');
                updateNotificationCount();
                
                // Redirect after a short delay to allow the mark as read to process
                if (redirectUrl && redirectUrl !== '#') {
                    setTimeout(() => {
                        window.location.href = redirectUrl;
                    }, 100);
                }
            }).fail(function(xhr, status, error) {
                console.error('Failed to mark notification as read:', status, error);
                if (redirectUrl && redirectUrl !== '#') {
                    window.location.href = redirectUrl;
                }
            });
        } else if (redirectUrl && redirectUrl !== '#') {
            window.location.href = redirectUrl;
        }
        
        return false;
    });

    // Load initial data
    loadNotifications();
    updateNotificationCount();

    // Refresh notifications every 30 seconds
    setInterval(function() {
        loadNotifications();
        updateNotificationCount();
    }, 30000);

    // Show notifications when dropdown is opened
    $('#notification-icon').on('click', function() {
        loadNotifications();
    });
});
