window.NotificationManager = {
  notifications: [],
  maxNotifications: 5,
  defaultDuration: 3000,
  pauseOnHover: true,
  position: "top-right", // top-right, top-left, bottom-right, bottom-left, top-center, bottom-center
  soundEnabled: false,

  sounds: {
    success:
      "data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBgoOEhYaHiImKi4yNjo+QkZKTlJWWl5iZmpucnZ6foKGio6SlpqeoqaqrrK2ur7CxsrO0tba3uLm6u7y9vr/AwcLDxMXGx8jJysvMzc7P0NHS09TV1tfY2drb3N3e3+Dh4uPk5ebn6Onq6+zt7u/w8fLz9PX29/j5+vv8/f7/AP8A/gD9APwA+wD6APkA+AD3APYA9QD0APMA8gDxAPAA7wDuAO0A7ADrAOoA6QDoAOcA5gDlAOQA4wDiAOEA4ADfAN4A3QDcANsA2gDZANgA1wDWANUA1ADTANIA0QDQAM8AzgDNAMwAywDKAMkAyADHAMYAxQDEAMMA",
    error:
      "data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAAD/AP4A/QD8APsA+gD5APgA9wD2APUA9ADzAPIA8QDwAO8A7gDtAOwA6wDqAOkA6ADnAOYA5QDkAOMA4gDhAOAA3wDeAN0A3ADbANoA2QDYANcA1gDVANQA0wDSANEA0ADPAM4AzQDMAMsAygDJAMgAxwDGAMUAxADDAMIAwQDAAL8AvgC9ALwAuwC6ALkAuAC3ALYAtQC0ALMAs",
    info: "data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACAgYKDhIWGh4iJiouMjY6PkJGSk5SVlpeYmZqbnJ2en6ChoqOkpaanqKmqq6ytrq+wsbKztLW2t7i5uru8vb6/wMHCw8TFxsfIycrLzM3Oz9DR0tPU1dbX2Nna29zd3t/g4eLj5OXm5+jp6uvs7e7v8PHy8/T19vf4+fr7/P3+/w==",
    warning:
      "data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACAg4aJjI+Sl5qdn6KlqKuus7a5vL/CxcjLztHU19rd4OPm6evt8PP2+fz/",
  },

  styles: {
    success: {
      bg: "bg-gradient-to-r from-emerald-500 to-green-500",
      icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
      </svg>`,
      ring: "ring-2 ring-emerald-500/20",
    },
    error: {
      bg: "bg-gradient-to-r from-red-500 to-rose-500",
      icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
      </svg>`,
      ring: "ring-2 ring-red-500/20",
    },
    info: {
      bg: "bg-gradient-to-r from-blue-500 to-cyan-500",
      icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>`,
      ring: "ring-2 ring-blue-500/20",
    },
    warning: {
      bg: "bg-gradient-to-r from-amber-500 to-orange-500",
      icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
      </svg>`,
      ring: "ring-2 ring-amber-500/20",
    },
  },

  getPositionClasses() {
    const positions = {
      "top-right": "right-4",
      "top-left": "left-4",
      "bottom-right": "right-4",
      "bottom-left": "left-4",
      "top-center": "left-1/2 -translate-x-1/2",
      "bottom-center": "left-1/2 -translate-x-1/2",
    };
    return positions[this.position] || positions["top-right"];
  },

  show(message, type = "success", options = {}) {
    // Handle both old API (duration as number) and new API (options object)
    if (typeof options === "number") {
      options = { duration: options };
    }

    const config = {
      duration: options.duration ?? this.defaultDuration,
      closable: options.closable !== false,
      actions: options.actions || [],
      onClick: options.onClick,
      icon: options.icon,
      className: options.className || "",
      id:
        options.id ||
        `notif-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`,
    };

    // Check for duplicate ID
    if (this.notifications.find((n) => n._id === config.id)) {
      return this.notifications.find((n) => n._id === config.id);
    }

    // Enforce max notifications limit
    if (this.notifications.length >= this.maxNotifications) {
      this.remove(this.notifications[0]);
    }

    const style = this.styles[type] || this.styles.info;
    const notification = this.createNotification(message, style, type, config);

    document.body.appendChild(notification);
    this.notifications.push(notification);
    this.updatePositions();
    this.animateIn(notification);

    if (config.duration > 0) {
      this.startTimer(notification, config.duration);
    }

    // Play sound
    if (this.soundEnabled && this.sounds[type]) {
      this.playSound(type);
    }

    // Dispatch custom event
    window.dispatchEvent(
      new CustomEvent("notificationShown", {
        detail: { notification, type, message },
      }),
    );

    return notification;
  },

  createNotification(message, style, type, config) {
    const notification = document.createElement("div");
    const positionClass = this.getPositionClasses();

    notification.className = `fixed ${positionClass} text-white px-4 py-3.5 rounded-xl shadow-2xl z-[9999] transition-all duration-300 ease-out flex items-center gap-3 min-w-[280px] max-w-[420px] backdrop-blur-sm ${style.bg} ${style.ring} ${config.className}`;
    notification.style.opacity = "0";

    // Different animation based on position
    if (this.position.includes("left")) {
      notification.style.transform = "translateX(-120%) scale(0.9)";
    } else if (this.position.includes("center")) {
      notification.style.transform = "translateY(-100%) scale(0.9)";
    } else {
      notification.style.transform = "translateX(120%) scale(0.9)";
    }

    const iconHtml = config.icon || style.icon;
    const actionsHtml =
      config.actions.length > 0 ? this.createActions(config.actions) : "";
    const closeBtn = config.closable
      ? `
      <button class="flex-shrink-0 ml-1 w-6 h-6 rounded-md hover:bg-white/20 transition-all duration-200 flex items-center justify-center group notif-close" aria-label="Close notification">
        <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    `
      : "";

    notification.innerHTML = `
      <div class="flex-shrink-0 w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center backdrop-blur-sm">
        ${iconHtml}
      </div>
      <div class="flex-1 flex flex-col gap-2">
        <span class="font-medium text-sm leading-snug break-words">${this.escapeHtml(
          message,
        )}</span>
        ${actionsHtml}
      </div>
      ${closeBtn}
    `;

    // Add progress bar if duration is set
    if (config.duration > 0) {
      const progress = document.createElement("div");
      progress.className =
        "absolute bottom-0 left-0 h-1 bg-white/30 rounded-b-xl";
      progress.style.width = "100%";
      notification.appendChild(progress);
      notification._progressBar = progress;
    }

    // Event listeners
    if (config.closable) {
      const closeBtnEl = notification.querySelector(".notif-close");
      closeBtnEl?.addEventListener("click", (e) => {
        e.stopPropagation();
        this.remove(notification);
      });
    }

    // Click handler
    if (config.onClick) {
      notification.style.cursor = "pointer";
      notification.addEventListener("click", (e) => {
        if (
          !e.target.closest(".notif-close") &&
          !e.target.closest(".notif-action")
        ) {
          config.onClick(notification);
        }
      });
    }

    // Action buttons
    const actionButtons = notification.querySelectorAll(".notif-action");
    actionButtons.forEach((btn, index) => {
      btn.addEventListener("click", (e) => {
        e.stopPropagation();
        const action = config.actions[index];
        if (action.handler) {
          action.handler(notification);
        }
        if (action.closeOnClick !== false) {
          this.remove(notification);
        }
      });
    });

    // Pause on hover
    if (this.pauseOnHover && config.duration > 0) {
      notification.addEventListener("mouseenter", () =>
        this.pauseTimer(notification),
      );
      notification.addEventListener("mouseleave", () =>
        this.resumeTimer(notification),
      );
    }

    // Swipe to dismiss on mobile
    this.addSwipeGesture(notification);

    // Store metadata
    notification._id = config.id;
    notification._type = type;
    notification._duration = config.duration;
    notification._remainingTime = config.duration;
    notification._createdAt = Date.now();

    return notification;
  },

  createActions(actions) {
    return `
      <div class="flex gap-2 mt-1">
        ${actions
          .map(
            (action) => `
          <button class="notif-action px-3 py-1 bg-white/20 hover:bg-white/30 rounded-lg text-xs font-medium transition-all duration-200 backdrop-blur-sm">
            ${this.escapeHtml(action.label)}
          </button>
        `,
          )
          .join("")}
      </div>
    `;
  },

  addSwipeGesture(notification) {
    let startX = 0;
    let currentX = 0;
    let isSwiping = false;

    notification.addEventListener("touchstart", (e) => {
      startX = e.touches[0].clientX;
      isSwiping = true;
      notification.style.transition = "none";
    });

    notification.addEventListener("touchmove", (e) => {
      if (!isSwiping) return;
      currentX = e.touches[0].clientX;
      const diff = currentX - startX;

      if (this.position.includes("right")) {
        if (diff > 0) {
          notification.style.transform = `translateX(${diff}px) scale(${
            1 - Math.abs(diff) / 1000
          })`;
          notification.style.opacity = 1 - Math.abs(diff) / 300;
        }
      } else if (this.position.includes("left")) {
        if (diff < 0) {
          notification.style.transform = `translateX(${diff}px) scale(${
            1 - Math.abs(diff) / 1000
          })`;
          notification.style.opacity = 1 - Math.abs(diff) / 300;
        }
      }
    });

    notification.addEventListener("touchend", () => {
      if (!isSwiping) return;
      isSwiping = false;
      notification.style.transition = "all 0.3s ease-out";

      const diff = Math.abs(currentX - startX);
      if (diff > 100) {
        this.remove(notification);
      } else {
        notification.style.transform = "translateX(0) scale(1)";
        notification.style.opacity = "1";
      }
    });
  },

  animateIn(notification) {
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        notification.style.opacity = "1";
        if (this.position.includes("center")) {
          notification.style.transform =
            "translateX(-50%) translateY(0) scale(1)";
        } else {
          notification.style.transform = "translateX(0) scale(1)";
        }

        // Animate progress bar
        if (notification._progressBar && notification._duration > 0) {
          requestAnimationFrame(() => {
            notification._progressBar.style.transition = `width ${notification._duration}ms linear`;
            notification._progressBar.style.width = "0%";
          });
        }
      });
    });
  },

  startTimer(notification, duration) {
    notification._startTime = Date.now();
    notification._timeoutId = setTimeout(() => {
      this.remove(notification);
    }, duration);
  },

  pauseTimer(notification) {
    if (!notification._timeoutId) return;

    clearTimeout(notification._timeoutId);
    notification._remainingTime -= Date.now() - notification._startTime;

    if (notification._progressBar) {
      const computedStyle = window.getComputedStyle(notification._progressBar);
      const currentWidth = computedStyle.width;
      notification._progressBar.style.transition = "none";
      notification._progressBar.style.width = currentWidth;
    }
  },

  resumeTimer(notification) {
    if (notification._remainingTime <= 0) return;

    notification._startTime = Date.now();
    notification._timeoutId = setTimeout(() => {
      this.remove(notification);
    }, notification._remainingTime);

    if (notification._progressBar) {
      requestAnimationFrame(() => {
        notification._progressBar.style.transition = `width ${notification._remainingTime}ms linear`;
        notification._progressBar.style.width = "0%";
      });
    }
  },

  remove(notification) {
    if (!notification || !notification.parentElement) return;

    clearTimeout(notification._timeoutId);
    notification.style.opacity = "0";

    if (this.position.includes("left")) {
      notification.style.transform = "translateX(-120%) scale(0.9)";
    } else if (this.position.includes("center")) {
      notification.style.transform =
        "translateX(-50%) translateY(-100%) scale(0.9)";
    } else {
      notification.style.transform = "translateX(120%) scale(0.9)";
    }

    setTimeout(() => {
      notification.remove();
      this.notifications = this.notifications.filter((n) => n !== notification);
      this.updatePositions();

      // Dispatch custom event
      window.dispatchEvent(
        new CustomEvent("notificationRemoved", {
          detail: { id: notification._id, type: notification._type },
        }),
      );
    }, 300);
  },

  removeById(id) {
    const notification = this.notifications.find((n) => n._id === id);
    if (notification) {
      this.remove(notification);
    }
  },

  removeByType(type) {
    const toRemove = this.notifications.filter((n) => n._type === type);
    toRemove.forEach((n) => this.remove(n));
  },

  removeAll() {
    this.notifications.forEach((notification) => {
      clearTimeout(notification._timeoutId);
      notification.remove();
    });
    this.notifications = [];
  },

  updatePositions() {
    const isBottom = this.position.includes("bottom");
    let offset = 20;

    const notifs = isBottom
      ? [...this.notifications].reverse()
      : this.notifications;

    notifs.forEach((notification) => {
      if (notification.parentElement) {
        if (isBottom) {
          notification.style.bottom = `${offset}px`;
          notification.style.top = "auto";
        } else {
          notification.style.top = `${offset}px`;
          notification.style.bottom = "auto";
        }
        offset += notification.offsetHeight + 12;
      }
    });
  },

  playSound(type) {
    try {
      const audio = new Audio(this.sounds[type]);
      audio.volume = 0.3;
      audio.play().catch(() => {}); // Ignore autoplay errors
    } catch (e) {
      // Silently fail if audio can't play
    }
  },

  escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  },

  // Configuration methods
  setPosition(position) {
    this.position = position;
    this.updatePositions();
  },

  setMaxNotifications(max) {
    this.maxNotifications = max;
  },

  enableSound(enabled = true) {
    this.soundEnabled = enabled;
  },

  setPauseOnHover(enabled = true) {
    this.pauseOnHover = enabled;
  },

  // Convenience methods
  success(message, options) {
    return this.show(message, "success", options);
  },

  info(message, options) {
    return this.show(message, "info", options);
  },

  warning(message, options) {
    return this.show(message, "warning", options);
  },

  error(message, options) {
    return this.show(message, "error", options);
  },

  persistent(message, type = "info", options = {}) {
    return this.show(message, type, { ...options, duration: 0 });
  },

  // Promise-based confirmation dialog
  confirm(message, options = {}) {
    return new Promise((resolve) => {
      this.show(message, options.type || "warning", {
        duration: 0,
        closable: false,
        actions: [
          {
            label: options.confirmLabel || "Confirm",
            handler: (notif) => {
              resolve(true);
              this.remove(notif);
            },
          },
          {
            label: options.cancelLabel || "Cancel",
            handler: (notif) => {
              resolve(false);
              this.remove(notif);
            },
          },
        ],
      });
    });
  },
  // async loading(message, promise, options = {}) {
  //   const notif = this.show(message, "info", {
  //     duration: 0,
  //     closable: false,
  //     icon: `<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
  //       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
  //     </svg>`,
  //     ...options,
  //   });

  //   try {
  //     const result = await promise;
  //     this.remove(notif);
  //     this.success(options.successMessage || "Completed successfully!");
  //     return result;
  //   } catch (error) {
  //     this.remove(notif);
  //     this.error(options.errorMessage || "Operation failed");
  //     throw error;
  //   }
  // },
  // Loading notification with promise
  async loading(message, promise, options = {}) {
    const notif = this.show(message, "info", {
      duration: 0,
      closable: false,
      icon: `<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
      </svg>`,
      ...options,
    });

    try {
      const result = await promise;
      this.remove(notif);
      // ← Only show success if successMessage is not explicitly null
      if (options.successMessage !== null) {
        this.success(options.successMessage || "Completed successfully!");
      }
      return result;
    } catch (error) {
      this.remove(notif);
      this.error(options.errorMessage || "Operation failed");
      throw error;
    }
  },
};

// Example usage:
/*
NotificationManager.success("Saved successfully!");
NotificationManager.error("Failed to save", { duration: 5000 });

// With actions
NotificationManager.info("New message received", {
  actions: [
    { label: "View", handler: () => console.log("View clicked") },
    { label: "Dismiss", closeOnClick: true }
  ]
});

// With click handler
NotificationManager.warning("Update available", {
  onClick: () => console.log("Notification clicked"),
  duration: 0
});

// Confirmation dialog
const confirmed = await NotificationManager.confirm("Delete this item?", {
  confirmLabel: "Delete",
  cancelLabel: "Keep"
});

// Loading with promise
await NotificationManager.loading("Saving...", saveData(), {
  successMessage: "Saved!",
  errorMessage: "Save failed"
});

// Configuration
NotificationManager.setPosition('bottom-right');
NotificationManager.enableSound(true);
NotificationManager.setMaxNotifications(3);

// Custom icon
NotificationManager.success("Custom icon", {
  icon: '<svg>...</svg>'
});

// Remove specific notification
const notif = NotificationManager.info("ID example", { id: 'my-notif' });
NotificationManager.removeById('my-notif');

// Event listeners
window.addEventListener('notificationShown', (e) => {
  console.log('Notification shown:', e.detail);
});
*/
