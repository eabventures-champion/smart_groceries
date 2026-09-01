$(function() {
	"use strict";
	new PerfectScrollbar(".header-message-list"), new PerfectScrollbar(".header-notifications-list"), $(".mobile-search-icon").on("click", function() {
		$(".search-bar").addClass("full-search-bar")
	}), $(".search-close").on("click", function() {
		$(".search-bar").removeClass("full-search-bar")
	}), $(".mobile-toggle-menu").on("click", function() {
		$(".wrapper").addClass("toggled")
	}), $(".toggle-icon").click(function() {
		$(".wrapper").hasClass("toggled") ? ($(".wrapper").removeClass("toggled"), $(".sidebar-wrapper").unbind("hover")) : ($(".wrapper").addClass("toggled"), $(".sidebar-wrapper").hover(function() {
			$(".wrapper").addClass("sidebar-hovered")
		}, function() {
			$(".wrapper").removeClass("sidebar-hovered")
		}))
	}), $(document).ready(function() {
		$(window).on("scroll", function() {
			$(this).scrollTop() > 300 ? $(".back-to-top").fadeIn() : $(".back-to-top").fadeOut()
		}), $(".back-to-top").on("click", function() {
			return $("html, body").animate({
				scrollTop: 0
			}, 600), !1
		})
	}), $(function() {
		$("#menu").metisMenu();

		var currentUrl = window.location.href.split(/[?#]/)[0].replace(/\/+$/, "");
		var currentPath = window.location.pathname.replace(/\/+$/, "");
		var matchedLink = null;

		// 1. Exact URL match
		$(".metismenu li a").each(function() {
			var linkUrl = this.href.split(/[?#]/)[0].replace(/\/+$/, "");
			if (linkUrl && linkUrl === currentUrl) {
				matchedLink = $(this);
				return false;
			}
		});

		// 2. Sub-path / Resource prefix match if exact match not found (e.g. edit, add pages)
		if (!matchedLink || !matchedLink.length) {
			var bestLength = 0;
			$(".metismenu li a").each(function() {
				var linkPath = this.pathname.replace(/\/+$/, "");
				if (linkPath && linkPath !== "" && linkPath !== "/" && linkPath !== "/admin/dashboard" && linkPath !== "/expert/dashboard") {
					if (currentPath.indexOf(linkPath) === 0 && linkPath.length > bestLength) {
						matchedLink = $(this);
						bestLength = linkPath.length;
					}
				}
			});
		}

		// 3. Action prefix fallback (e.g., /admin/add-location matches /admin/locations)
		if (!matchedLink || !matchedLink.length) {
			var pathSegment = currentPath.split("/").pop();
			if (pathSegment) {
				var baseKeyword = pathSegment.replace(/^(all|add|edit|delete|store|update)[-_.]/, "").replace(/[-_].*$/, "");
				if (baseKeyword && baseKeyword.length >= 3) {
					$(".metismenu li a").each(function() {
						if (this.pathname.toLowerCase().indexOf(baseKeyword.toLowerCase()) !== -1) {
							matchedLink = $(this);
							return false;
						}
					});
				}
			}
		}

		if (matchedLink && matchedLink.length) {
			matchedLink.addClass("active").parent("li").addClass("mm-active");

			var parentsLi = matchedLink.parents(".metismenu li");
			parentsLi.addClass("mm-active");
			parentsLi.children("a.has-arrow").attr("aria-expanded", "true").addClass("active");

			var parentsUl = matchedLink.parents(".metismenu ul");
			parentsUl.addClass("mm-show mm-collapse").attr("aria-expanded", "true");

			// Scroll active menu into view within simplebar container
			setTimeout(function() {
				var container = document.querySelector(".sidebar-wrapper .simplebar-content-wrapper") || document.querySelector(".sidebar-wrapper");
				if (container) {
					var topPos = matchedLink.offset().top;
					var containerTop = $(container).offset().top;
					var scrollOffset = topPos - containerTop + container.scrollTop - 150;
					if (scrollOffset > 100 || scrollOffset < 0) {
						$(container).animate({
							scrollTop: Math.max(0, scrollOffset)
						}, 300);
					}
				}
			}, 150);
		}
	}), $(".chat-toggle-btn").on("click", function() {
		$(".chat-wrapper").toggleClass("chat-toggled")
	}), $(".chat-toggle-btn-mobile").on("click", function() {
		$(".chat-wrapper").removeClass("chat-toggled")
	}), $(".email-toggle-btn").on("click", function() {
		$(".email-wrapper").toggleClass("email-toggled")
	}), $(".email-toggle-btn-mobile").on("click", function() {
		$(".email-wrapper").removeClass("email-toggled")
	}), $(".compose-mail-btn").on("click", function() {
		$(".compose-mail-popup").show()
	}), $(".compose-mail-close").on("click", function() {
		$(".compose-mail-popup").hide()
	}), $(".switcher-btn").on("click", function() {
		$(".switcher-wrapper").toggleClass("switcher-toggled")
	}), $(".close-switcher").on("click", function() {
		$(".switcher-wrapper").removeClass("switcher-toggled")
	}), $("#lightmode").on("click", function() {
		$("html").attr("class", "light-theme")
	}), $("#darkmode").on("click", function() {
		$("html").attr("class", "dark-theme")
	}), $("#semidark").on("click", function() {
		$("html").attr("class", "semi-dark")
	}), $("#minimaltheme").on("click", function() {
		$("html").attr("class", "minimal-theme")
	}), $("#headercolor1").on("click", function() {
		$("html").addClass("color-header headercolor1"), $("html").removeClass("headercolor2 headercolor3 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor2").on("click", function() {
		$("html").addClass("color-header headercolor2"), $("html").removeClass("headercolor1 headercolor3 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor3").on("click", function() {
		$("html").addClass("color-header headercolor3"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor4").on("click", function() {
		$("html").addClass("color-header headercolor4"), $("html").removeClass("headercolor1 headercolor2 headercolor3 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor5").on("click", function() {
		$("html").addClass("color-header headercolor5"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor3 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor6").on("click", function() {
		$("html").addClass("color-header headercolor6"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor3 headercolor7 headercolor8")
	}), $("#headercolor7").on("click", function() {
		$("html").addClass("color-header headercolor7"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor3 headercolor8")
	}), $("#headercolor8").on("click", function() {
		$("html").addClass("color-header headercolor8"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor7 headercolor3")
	})


   // sidebar colors 



    $('#sidebarcolor1').click(theme1);
    $('#sidebarcolor2').click(theme2);
    $('#sidebarcolor3').click(theme3);
    $('#sidebarcolor4').click(theme4);
    $('#sidebarcolor5').click(theme5);
    $('#sidebarcolor6').click(theme6);
    $('#sidebarcolor7').click(theme7);
    $('#sidebarcolor8').click(theme8);

    function theme1() {
      $('html').attr('class', 'color-sidebar sidebarcolor1');
    }

    function theme2() {
      $('html').attr('class', 'color-sidebar sidebarcolor2');
    }

    function theme3() {
      $('html').attr('class', 'color-sidebar sidebarcolor3');
    }

    function theme4() {
      $('html').attr('class', 'color-sidebar sidebarcolor4');
    }
	
	function theme5() {
      $('html').attr('class', 'color-sidebar sidebarcolor5');
    }
	
	function theme6() {
      $('html').attr('class', 'color-sidebar sidebarcolor6');
    }

    function theme7() {
      $('html').attr('class', 'color-sidebar sidebarcolor7');
    }

    function theme8() {
      $('html').attr('class', 'color-sidebar sidebarcolor8');
    }








});