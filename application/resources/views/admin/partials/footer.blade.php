
			<!-- Start Footer -->
			<footer class="footer d-block d-md-flex justify-content-between text-md-start text-center">
				<p class="mb-md-0 mb-1">Copyright ©
					<script>document.write(new Date().getFullYear())</script> Dashboard
				</p>
			</footer>
			<!-- End Footer -->

		</div>

		<!-- ========================
			End Page Content
		========================= -->

	</div>
	<!-- End Wrapper -->

	<!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
	<!-- Simplebar JS -->
	<script src="{{ asset('/basedir/webpanel'); }}/js/simplebar.min.js"></script>
	<!-- Custom Json Js -->
	<script src="{{ asset('/basedir/webpanel'); }}/js/dashboard.js"></script>
	<!-- Main JS -->
	<script src="{{ asset('/basedir/webpanel'); }}/js/script.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
	<!-- Page Scripts -->

   
	@stack('scripts')

	<script>
        var Alert = undefined;
        (function(Alert) {
        var alert, error, trash, info, success, warning, _container;
        info = function(message, title, options) {
            return alert("info", message, title, "ti ti-tag", options);
        };
        warning = function(message, title, options) {
            return alert("warning", message, title, "ti ti-pin", options);
        };
        error = function(message, title, options) {
            return alert("error", message, title, "ti ti-help", options);
        };

        trash = function(message, title, options) {
            return alert("trash", message, title, "ti ti-trash", options);
        };

        success = function(message, title, options) {
            return alert("success", message, title, "ti ti-check", options);
        };
        alert = function(type, message, title, icon, options) {
            var alertElem, messageElem, titleElem, iconElem, innerElem, _container;
            if (typeof options === "undefined") {
            options = {};
            }
            options = $.extend({}, Alert.defaults, options);
            if (!_container) {
            _container = $("#alerts");
            if (_container.length === 0) {
                _container = $("<ul>").attr("id", "alerts").appendTo($("body"));
            }
            }
            if (options.width) {
            _container.css({
                width: options.width
            });
            }
            alertElem = $("<li>").addClass("alert").addClass("alert-" + type);
            setTimeout(function() {
            alertElem.addClass('open');
            }, 1);
            if (icon) {
            iconElem = $("<i>").addClass(icon);
            alertElem.append(iconElem);
            }
            innerElem = $("<div>").addClass("alert-block");
            //innerElem = $("<i>").addClass("fa fa-times");
            alertElem.append(innerElem);
            if (title) {
            titleElem = $("<div>").addClass("alert-title").append(title);
            innerElem.append(titleElem);
            
            }
            if (message) {
            messageElem = $("<div>").addClass("alert-message").append(message);
            //innerElem.append("<i class="fa fa-times"></i>");
            innerElem.append(messageElem);
            //innerElem.append("<em>Click to Dismiss</em>");
        //      innerElemc = $("<i>").addClass("fa fa-times");

            }
            if (options.displayDuration > 0) {
            setTimeout((function() {
                leave();
            }), options.displayDuration);
            } else {
            innerElem.append("<em>Click to Dismiss</em>");
            }
            alertElem.on("click", function() {
            leave();
            });

            function leave() {
            alertElem.removeClass('open');
            alertElem.one('webkitTransitionEnd otransitionend oTransitionEnd msTransitionEnd transitionend', function() {
                return alertElem.remove();
            });
            }
            return _container.prepend(alertElem);
        };
        Alert.defaults = {
            width: "",
            icon: "",
            displayDuration: 3000,
            pos: ""
        };
        Alert.info = info;
        Alert.warning = warning;
        Alert.error = error;
        Alert.trash = trash;
        Alert.success = success;
        return _container = void 0;

        })(Alert || (Alert = {}));

        this.Alert = Alert;
    </script>

    <script>

    function showLoader()
    {
        $("#preloader").show();
    }

    function hideLoader()
    {
        $("#preloader").hide();
    }

    /*
    |--------------------------------------------------------------------------
    | Show Loader
    |--------------------------------------------------------------------------
    */

    function showLoader()
    {
        $("#preloader").fadeIn();
    }

    /*
    |--------------------------------------------------------------------------
    | Hide Loader
    |--------------------------------------------------------------------------
    */

    function hideLoader()
    {
        $("#preloader").fadeOut();
    }

    /*
    |--------------------------------------------------------------------------
    | Hide Loader On Page Load
    |--------------------------------------------------------------------------
    */

    $(window).on('load', function () {

        hideLoader();

    });

    </script>
</body>
</html>