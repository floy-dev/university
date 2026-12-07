x = 15:40;

// Функции принадлежности по точкам из приложения А
muA1 = interp1([15 22 26 40], [1 1 0 0], x, "linear");
muA2 = interp1([15 22 26 30 34 40], [0 0 1 1 0 0], x, "linear");
muA3 = interp1([15 30 34 40], [0 0 1 1], x, "linear");

graph = scf();
graph.axes_size = [1000 560];
plot(x, muA1, "b-", x, muA2, "r--", x, muA3, "g-.");

axes = gca();
axes.tight_limits = "on";
axes.data_bounds = [14.5 -0.06; 40.5 1.08];
axes.margins = [0.10 0.29 0.08 0.14];

temperatureTicks = [15 22 26 30 34 40];
axes.x_ticks = tlist(["ticks" "locations" "labels"], temperatureTicks, string(temperatureTicks));
membershipTicks = 0:0.25:1;
axes.y_ticks = tlist(["ticks" "locations" "labels"], membershipTicks, string(membershipTicks));
xgrid();

xlabel("Температура, °C");
ylabel("Степень принадлежности μ(x)");
legend(["A1 — Прохладная"; "A2 — Нормальная"; "A3 — Довольно жарко"], "out_upper_right");

outputPath = get_absolute_file_path("diagram.sci") + "diagram.png";
xs2png(graph, outputPath);
