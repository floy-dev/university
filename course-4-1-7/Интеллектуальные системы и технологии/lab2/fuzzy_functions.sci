// Функции расчёта и построения графиков

function y = lab2_terms(x, nodes)
    x = x(:);
    y = zeros(size(x, "*"), size(nodes, 1));
    for k = 1:size(nodes, 1)
        a = nodes(k, 1);
        b = nodes(k, 2);
        c = nodes(k, 3);
        if a == b then
            mu = (c - x) / (c - b);
        elseif b == c then
            mu = (x - a) / (b - a);
        else
            mu = min((x - a) / (b - a), (c - x) / (c - b));
        end
        y(:, k) = max(0, min(1, mu));
    end
endfunction

function [mamdani, larsen] = lab2_activate(x, nodes, levels)
    base = lab2_terms(x, nodes);
    alpha = ones(size(base, 1), 1) * matrix(levels, 1, -1);
    mamdani = min(base, alpha);
    larsen = base .* alpha;
endfunction

function y = lab2_sorted(x)
    y = gsort(unique(x(:)), "g", "i");
endfunction

function labels = lab2_degree_labels(terms, degrees)
    labels = terms;
    for k = 1:size(terms, "*")
        labels(k) = msprintf("%s = %.2f", terms(k), degrees(k));
    end
endfunction

function x = lab2_envelope_grid(knots, heights)
    x = knots;
    for first = 1:(size(heights, 2) - 1)
        for second = (first + 1):size(heights, 2)
            difference = heights(:, first) - heights(:, second);
            crosses = find(difference(1:$-1) .* difference(2:$) < 0);
            for segment = crosses
                y0 = knots(segment);
                y1 = knots(segment + 1);
                d0 = difference(segment);
                d1 = difference(segment + 1);
                x($ + 1, 1) = y0 - d0 * (y1 - y0) / (d1 - d0);
            end
        end
    end
    x = lab2_sorted(x);
endfunction

function [som, lom, mom] = lab2_maximum_methods(x, heights)
    peak = max(heights);
    indices = find(abs(heights - peak) < 1e-10);
    som = x(indices(1));
    lom = x(indices($));
    // У Мамдани максимум на одном отрезке, у Ларсена в одной точке
    mom = (som + lom) / 2;
endfunction

function lab2_figure(number, name, windowSize)
    fig = scf(number);
    clf(fig);
    fig.figure_name = name;
    fig.figure_size = windowSize;
endfunction

function lab2_axes(titleText, horizontalLabel, bounds)
    ax = gca();
    ax.data_bounds = bounds;
    ax.box = "on";
    xgrid();
    xtitle(titleText, horizontalLabel, "Степень принадлежности");
endfunction

function lab2_plot_terms(x, curves, labels)
    ax = gca();
    ax.auto_clear = "off";
    ax.margins = [0.11 0.25 0.14 0.20];
    lineStyles = ["b-", "m--", "g-.", "r-", "c--", "k-.", "m-"];
    for k = 1:size(curves, 2)
        plot(x, curves(:, k), lineStyles(k), "LineWidth", 2);
    end
    legend(labels, "out_upper_right");
endfunction

function lab2_input_points(inputValue, degrees)
    ax = gca();
    ax.auto_clear = "off";
    plot([inputValue; inputValue], [0; 1.05], "k--");
    values = degrees(degrees > 0);
    plot(inputValue * ones(values(:)), values(:), "ko", "MarkerSize", 7);
endfunction

function lab2_plot_result(x, mu, sampleX, sampleMu, cog, algorithm)
    ax = gca();
    ax.auto_clear = "off";
    ax.margins = [0.11 0.25 0.14 0.20];
    plot(x, mu, "b-", "LineWidth", 2);
    positive = sampleMu > 0;
    plot(sampleX(positive), sampleMu(positive), "bo", "MarkerSize", 5);
    plot([cog; cog], [0; 0.46], "r--", "LineWidth", 2);
    legend(["Итоговая функция", "Сетка 5°", "Центр тяжести"], "out_upper_right");
    lab2_axes(msprintf("%s — COG = %.2f°", algorithm, cog), ..
              "Угол поворота, °", [-72 0; 18 0.5]);
endfunction
