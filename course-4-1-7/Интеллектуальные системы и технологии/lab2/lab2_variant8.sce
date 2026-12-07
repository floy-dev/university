// Лабораторная работа 2, задание 1, вариант 8
// Запустить этот файл в графическом режиме Scilab

scriptDir = get_absolute_file_path("lab2_variant8.sce");
exec(scriptDir + "fuzzy_functions.sci", -1);

temperature = 26;
temperatureRate = -0.4;
angleMin = -90;
angleMax = 90;

temperatureTerms = ["NB", "NS", "Z", "PS", "PB"];
rateTerms = ["NS", "Z", "PS"];
angleTerms = ["NB", "NM", "NS", "Z", "PS", "PM", "PB"];

// Первые два входа и выход заданы узлами [левый край, вершина, правый край]
// Для крайних термов два совпадающих узла задают горизонтальную часть высотой 1
temperatureNodes = [5 5 10; 5 10 16; 15 17.5 20; 19 25 30; 25 30 30];
rateNodes = [-1 -1 0; -0.5 0 0.5; 0 1 1];
angleNodes = [-68 -68 -45; -68 -45 -23; -45 -23 0; -10 0 10; ..
              0 23 45; 23 45 68; 45 68 68];

// Строка матрицы соответствует номеру правила из таблицы 2.4
// Столбцы содержат номера термов температуры, скорости и угла
rules = [5 3 1;
         5 1 3;
         4 3 2;
         4 1 4;
         1 1 7;
         1 3 5;
         2 1 6;
         2 3 4;
         5 2 2;
         4 2 3;
         1 2 6;
         2 2 5;
         3 3 3;
         3 1 5;
         3 2 4];

temperatureDegrees = lab2_terms(temperature, temperatureNodes);
rateDegrees = lab2_terms(temperatureRate, rateNodes);
strengths = zeros(size(rules, 1), 1);
for ruleNumber = 1:size(rules, 1)
    strengths(ruleNumber) = min(temperatureDegrees(rules(ruleNumber, 1)), ..
                                rateDegrees(rules(ruleNumber, 2)));
end
activeRules = find(strengths > 0);

// Для одинаковых заключений сохраняем максимальную степень срабатывания
levels = zeros(1, size(angleNodes, 1));
for ruleNumber = activeRules
    term = rules(ruleNumber, 3);
    levels(term) = max(levels(term), strengths(ruleNumber));
end
activeTerms = find(levels > 0);
activeNodes = angleNodes(activeTerms, :);
activeLevels = levels(activeTerms);
activeLabels = angleTerms(activeTerms);
for k = 1:size(activeTerms, "*")
    matchingRules = find((rules(:, 3) == activeTerms(k)) & (strengths > 0));
    activeLabels(k) = msprintf("%s — правила %s", angleTerms(activeTerms(k)), ..
                               strcat(string(matchingRules), ", "));
end

// Точки излома Мамдани вычисляются из условия mu(y) = alpha
leftCuts = activeNodes(:, 1) + activeLevels(:) .* (activeNodes(:, 2) - activeNodes(:, 1));
rightCuts = activeNodes(:, 3) - activeLevels(:) .* (activeNodes(:, 3) - activeNodes(:, 2));
baseKnots = lab2_sorted([angleMin; activeNodes(:); angleMax]);
mamdaniKnots = lab2_sorted([baseKnots; leftCuts; rightCuts]);
mamdaniBase = lab2_activate(mamdaniKnots, activeNodes, activeLevels);
[unusedMamdani, larsenAtBaseKnots] = lab2_activate(baseKnots, activeNodes, activeLevels);

// Добавляем пересечения прямых между соседними изломами для точной верхней огибающей
mamdaniX = lab2_envelope_grid(mamdaniKnots, mamdaniBase);
larsenX = lab2_envelope_grid(baseKnots, larsenAtBaseKnots);
mamdaniActivated = lab2_activate(mamdaniX, activeNodes, activeLevels);
[unusedMamdani, larsenActivated] = lab2_activate(larsenX, activeNodes, activeLevels);
mamdaniResult = max(mamdaniActivated, "c");
larsenResult = max(larsenActivated, "c");

// Сетка 5 градусов используется для расчёта центра тяжести по дискретной формуле
sampleX = (angleMin:5:angleMax)';
[sampleMamdani, sampleLarsen] = lab2_activate(sampleX, activeNodes, activeLevels);
sampleMamdani = max(sampleMamdani, "c");
sampleLarsen = max(sampleLarsen, "c");
cogM = sum(sampleX .* sampleMamdani) / sum(sampleMamdani);
cogL = sum(sampleX .* sampleLarsen) / sum(sampleLarsen);
[somM, lomM, momM] = lab2_maximum_methods(mamdaniX, mamdaniResult);
[somL, lomL, momL] = lab2_maximum_methods(larsenX, larsenResult);

mprintf("\nЛР 2  |  Задание 1  |  Вариант 8\n");
mprintf("Температура: %.0f °C, скорость: %.1f °C/мин\n", temperature, temperatureRate);
mprintf("Активные правила и степени срабатывания:\n");
for ruleNumber = activeRules
    mprintf("  %2d -> %s, alpha = %.2f\n", ruleNumber, angleTerms(rules(ruleNumber, 3)), ..
            strengths(ruleNumber));
end
mprintf("\nДефаззификация (углы в градусах)\n");
mprintf("Алгоритм      COG (шаг 5°)       SOM       LOM       MOM\n");
mprintf("Мамдани             %6.2f    %6.2f    %6.2f    %6.2f\n", cogM, somM, lomM, momM);
mprintf("Ларсен              %6.2f    %6.2f    %6.2f    %6.2f\n", cogL, somL, lomL, momL);
mprintf("\nНенулевые точки сетки для центра тяжести\n");
mprintf("Угол, °       Мамдани        Ларсен\n");
for k = find((sampleMamdani > 0) | (sampleLarsen > 0))
    mprintf("%7.0f       %7.4f       %7.4f\n", sampleX(k), sampleMamdani(k), sampleLarsen(k));
end

// В режиме -nwni доступны результаты расчёта в консоли
if getscilabmode() <> "NWNI" then
    lab2_figure(821, "ЛР 2 — 1. Фаззификация", [1000 750]);

    subplot(2, 1, 1);
    gridX = lab2_sorted([0; temperatureNodes(:); temperature; 35]);
    lab2_plot_terms(gridX, lab2_terms(gridX, temperatureNodes), ..
                    lab2_degree_labels(temperatureTerms, temperatureDegrees));
    lab2_input_points(temperature, temperatureDegrees);
    lab2_axes("Температура воздуха при 26 °C", "Температура, °C", [0 0; 35 1.10]);

    subplot(2, 1, 2);
    gridX = lab2_sorted([-1.25; rateNodes(:); temperatureRate; 1.25]);
    lab2_plot_terms(gridX, lab2_terms(gridX, rateNodes), ..
                    lab2_degree_labels(rateTerms, rateDegrees));
    lab2_input_points(temperatureRate, rateDegrees);
    lab2_axes("Скорость изменения температуры при −0,4 °C/мин", ..
              "Скорость, °C/мин", [-1.25 0; 1.25 1.10]);

    lab2_figure(822, "ЛР 2 — 2. Выходные термы", [1000 470]);
    gridX = lab2_sorted([angleMin; angleNodes(:); angleMax]);
    lab2_plot_terms(gridX, lab2_terms(gridX, angleNodes), angleTerms);
    lab2_axes("Семь исходных функций принадлежности угла", ..
              "Угол поворота, °", [angleMin 0; angleMax 1.10]);

    lab2_figure(823, "ЛР 2 — 3. Активизация", [1000 750]);

    subplot(2, 1, 1);
    lab2_plot_terms(mamdaniX, mamdaniActivated, activeLabels);
    lab2_axes("Мамдани — отсечение на уровне срабатывания", "Угол поворота, °", [-72 0; 18 0.5]);

    subplot(2, 1, 2);
    lab2_plot_terms(larsenX, larsenActivated, activeLabels);
    lab2_axes("Ларсен — умножение на степень срабатывания", "Угол поворота, °", [-72 0; 18 0.5]);

    lab2_figure(824, "ЛР 2 — 4. Аккумулирование и дефаззификация", [1000 750]);

    subplot(2, 1, 1);
    lab2_plot_result(mamdaniX, mamdaniResult, sampleX, sampleMamdani, cogM, "Мамдани");

    subplot(2, 1, 2);
    lab2_plot_result(larsenX, larsenResult, sampleX, sampleLarsen, cogL, "Ларсен");
end
